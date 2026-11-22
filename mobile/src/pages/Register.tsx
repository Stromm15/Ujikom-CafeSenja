// mobile/src/pages/Register.tsx
import React, { useState } from 'react';
import { IonContent, IonPage, IonToast, useIonRouter } from '@ionic/react';
import { apiFetch } from '../config/api';
import '../theme/senja.css';

const Register: React.FC = () => {
  const router = useIonRouter();
  const [nama, setNama] = useState('');
  const [nomorHp, setNomorHp] = useState('');
  const [password, setPassword] = useState('');
  const [ulangiPassword, setUlangiPassword] = useState('');
  const [loading, setLoading] = useState(false);
  const [toast, setToast] = useState<{ show: boolean; msg: string; color: string }>({
    show: false, msg: '', color: 'danger'
  });

  const handleDaftar = async (e: React.FormEvent) => {
    e.preventDefault();

    if (!nama.trim()) {
      return setToast({ show: true, msg: 'Nama wajib diisi.', color: 'danger' });
    }
    if (!/^[0-9]{10,}$/.test(nomorHp)) {
      return setToast({ show: true, msg: 'Nomor HP harus angka dan minimal 10 digit.', color: 'danger' });
    }
    if (password.length < 8) {
      return setToast({ show: true, msg: 'Password minimal 8 karakter.', color: 'danger' });
    }
    if (password !== ulangiPassword) {
      return setToast({ show: true, msg: 'Ulangi password tidak sama.', color: 'danger' });
    }

    setLoading(true);
    try {
      await apiFetch('/register', {
        method: 'POST',
        body: JSON.stringify({
          nama,
          nomor_hp: nomorHp,
          password,
          password_confirmation: ulangiPassword,
        }),
      });

      setToast({ show: true, msg: 'Akun berhasil dibuat! Silakan masuk.', color: 'success' });
      setTimeout(() => router.push('/login', 'root', 'replace'), 1000);
    } catch (err: any) {
      setToast({ show: true, msg: err.message, color: 'danger' });
    } finally {
      setLoading(false);
    }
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
          </div>

          <h2 className="page-title">Daftar Akun</h2>

          <form onSubmit={handleDaftar}>
            <div className="form-group">
              <label className="form-label">Nama Anda</label>
              <input
                type="text"
                className="senja-input"
                placeholder="Masukan nama Anda"
                value={nama}
                onChange={(e) => setNama(e.target.value)}
              />
            </div>

            <div className="form-group">
              <label className="form-label">Nomor HP</label>
              <input
                type="tel"
                inputMode="numeric"
                className="senja-input"
                placeholder="08xxxxxxxxxx"
                value={nomorHp}
                onChange={(e) => setNomorHp(e.target.value)}
              />
              <small className="hint-text">
                Hanya angka, minimal 10 digit, dan belum dipakai akun lain.
              </small>
            </div>

            <div className="form-group">
              <label className="form-label">Password (minimal 8 karakter)</label>
              <input
                type="password"
                className="senja-input"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
              />
            </div>

            <div className="form-group">
              <label className="form-label">Ulangi password</label>
              <input
                type="password"
                className="senja-input"
                value={ulangiPassword}
                onChange={(e) => setUlangiPassword(e.target.value)}
              />
            </div>

            <button type="submit" className="btn-senja" disabled={loading}>
              {loading ? 'Memproses...' : 'Daftar'}
            </button>
          </form>

          <p style={{ textAlign: 'center', marginTop: '16px', fontSize: '14px' }}>
            Sudah punya akun?{' '}
            <span
              onClick={() => router.push('/login')}
              style={{ fontWeight: 700, color: '#111', textDecoration: 'underline', cursor: 'pointer' }}
            >
              Masuk
            </span>
          </p>
        </div>

        <IonToast
          isOpen={toast.show}
          message={toast.msg}
          duration={2500}
          color={toast.color}
          onDidDismiss={() => setToast({ ...toast, show: false })}
        />
      </IonContent>
    </IonPage>
  );
};

export default Register;
