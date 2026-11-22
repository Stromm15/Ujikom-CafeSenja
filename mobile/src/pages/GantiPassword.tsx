// mobile/src/pages/GantiPassword.tsx
import React, { useState } from 'react';
import { IonContent, IonFooter, IonPage, IonToast, useIonRouter } from '@ionic/react';
import { apiFetch } from '../config/api';
import '../theme/senja.css';

const GantiPassword: React.FC = () => {
  const router = useIonRouter();
  const [passwordLama, setPasswordLama] = useState('');
  const [passwordBaru, setPasswordBaru] = useState('');
  const [konfirmasiPassword, setKonfirmasiPassword] = useState('');
  const [loading, setLoading] = useState(false);
  const [toast, setToast] = useState({ show: false, msg: '', color: 'danger' });

  const user = JSON.parse(localStorage.getItem('user') || '{}');
  const wajibGanti = Boolean(user.wajib_ganti_pw);

  const handleSubmit = async (e?: React.FormEvent) => {
    if (e) e.preventDefault();
    setLoading(true);
    try {
      const res = await apiFetch('/ganti-password', {
        method: 'POST',
        body: JSON.stringify({
          password_lama: passwordLama,
          password_baru: passwordBaru,
          password_baru_confirmation: konfirmasiPassword,
        }),
      });

      const updatedUser = { ...user, wajib_ganti_pw: false };
      localStorage.setItem('user', JSON.stringify(updatedUser));

      setToast({ show: true, msg: res.message || 'Password berhasil diperbarui!', color: 'success' });
      setPasswordLama('');
      setPasswordBaru('');
      setKonfirmasiPassword('');

      setTimeout(() => {
        router.push('/pesan', 'root', 'replace');
      }, 1000);
    } catch (err: any) {
      setToast({ show: true, msg: err.message, color: 'danger' });
    } finally {
      setLoading(false);
    }
  };

  const handleLogout = async () => {
    try {
      await apiFetch('/logout', { method: 'POST' });
    } catch (_) {}
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    router.push('/login', 'root', 'replace');
  };

  return (
    <IonPage>
      <IonContent>
        <div className="senja-container">
          <div className="brand-header">
            <div>
              <h1 className="brand-title">Kopi <span>Senja</span></h1>
              <p className="brand-subtitle">Sistem kasir kedai kopi</p>
            </div>
            {!wajibGanti && (
              <button className="btn-logout-outline" onClick={handleLogout}>Logout</button>
            )}
          </div>

          <h2 className="page-title" style={{ marginBottom: '14px' }}>Ganti Password</h2>

          {wajibGanti && (
            <div
              style={{
                background: '#fad996',
                border: '1.2px solid #111',
                color: '#111',
                padding: '12px 14px',
                borderRadius: '10px',
                fontSize: '13.5px',
                lineHeight: '1.45',
                marginBottom: '18px',
              }}
            >
              Kamu memakai password sementara dari Kasir. Ganti sekarang untuk melanjutkan.
            </div>
          )}

          <form id="form-ganti-pw" onSubmit={handleSubmit}>
            <div className="form-group" style={{ marginBottom: '14px' }}>
              <label className="form-label" style={{ fontWeight: 700, fontSize: '14px', marginBottom: '6px', display: 'block' }}>
                {wajibGanti ? 'Password sementara' : 'Password lama'}
              </label>
              <input
                type="password"
                className="senja-input"
                style={{
                  background: '#ffffff',
                  border: '1.2px solid #111',
                  borderRadius: '10px',
                  padding: '12px',
                  width: '100%',
                }}
                value={passwordLama}
                onChange={(e) => setPasswordLama(e.target.value)}
                required
              />
            </div>

            <div className="form-group" style={{ marginBottom: '14px' }}>
              <label className="form-label" style={{ fontWeight: 700, fontSize: '14px', marginBottom: '6px', display: 'block' }}>
                Password baru (minimal 8 karakter)
              </label>
              <input
                type="password"
                className="senja-input"
                style={{
                  background: '#ffffff',
                  border: '1.2px solid #111',
                  borderRadius: '10px',
                  padding: '12px',
                  width: '100%',
                }}
                value={passwordBaru}
                onChange={(e) => setPasswordBaru(e.target.value)}
                required
              />
            </div>

            <div className="form-group" style={{ marginBottom: '14px' }}>
              <label className="form-label" style={{ fontWeight: 700, fontSize: '14px', marginBottom: '6px', display: 'block' }}>
                Ulangi password baru
              </label>
              <input
                type="password"
                className="senja-input"
                style={{
                  background: '#ffffff',
                  border: '1.2px solid #111',
                  borderRadius: '10px',
                  padding: '12px',
                  width: '100%',
                }}
                value={konfirmasiPassword}
                onChange={(e) => setKonfirmasiPassword(e.target.value)}
                required
              />
            </div>

            {!wajibGanti && (
              <button
                type="submit"
                className="btn-senja"
                style={{ marginTop: '8px', fontSize: '15px', padding: '13px' }}
                disabled={loading}
              >
                {loading ? 'Menyimpan...' : 'Simpan password'}
              </button>
            )}
          </form>
        </div>

        <IonToast
          isOpen={toast.show}
          message={toast.msg}
          duration={2500}
          color={toast.color}
          onDidDismiss={() => setToast({ ...toast, show: false })}
        />
      </IonContent>

      {wajibGanti ? (
        <IonFooter>
          <div
            style={{
              background: '#ffffff',
              borderTop: '1.5px solid #111',
              padding: '14px 16px',
            }}
          >
            <button
              type="submit"
              form="form-ganti-pw"
              className="btn-senja"
              style={{ margin: 0, fontSize: '15px', padding: '13px' }}
              disabled={loading}
            >
              {loading ? 'Menyimpan...' : 'Simpan password'}
            </button>
          </div>
        </IonFooter>
      ) : (
        <IonFooter>
          <div className="bottom-nav">
            <button className="nav-item active" onClick={() => router.push('/ganti-password')}>
              Ganti Password
            </button>
            <button className="nav-item" onClick={() => router.push('/pesan')}>
              Pesan
            </button>
            <button className="nav-item" onClick={() => router.push('/pesanan-saya')}>
              Pesanan saya
            </button>
          </div>
        </IonFooter>
      )}
    </IonPage>
  );
};

export default GantiPassword;
