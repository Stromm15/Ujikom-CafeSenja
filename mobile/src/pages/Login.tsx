// mobile/src/pages/Login.tsx
import React, { useState } from 'react';
import { IonContent, IonPage, IonToast, useIonRouter } from '@ionic/react';
import { apiFetch } from '../config/api';
import '../theme/senja.css';

const Login: React.FC = () => {
  const router = useIonRouter();
  const [nomorHp, setNomorHp] = useState('');
  const [password, setPassword] = useState('');
  const [loading, setLoading] = useState(false);
  const [toast, setToast] = useState({ show: false, msg: '' });

  const handleLogin = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);

    try {
      const res = await apiFetch('/login', {
        method: 'POST',
        body: JSON.stringify({ nomor_hp: nomorHp, password }),
      });

      localStorage.setItem('token', res.token);
      localStorage.setItem('user', JSON.stringify(res.user));

      if (res.user.wajib_ganti_pw || res.user.wajib_ganti_password) {
        router.push('/ganti-password?wajib=1', 'root', 'replace');
      } else {
        router.push('/pesan', 'root', 'replace');
      }
    } catch (err: any) {
      setToast({ show: true, msg: err.message });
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

          <h2 className="page-title">Masuk</h2>

          <form onSubmit={handleLogin}>
            <div className="form-group">
              <label className="form-label">Nomor HP</label>
              <input
                type="tel"
                inputMode="numeric"
                className="senja-input"
                value={nomorHp}
                onChange={(e) => setNomorHp(e.target.value)}
              />
            </div>

            <div className="form-group">
              <label className="form-label">Password</label>
              <input
                type="password"
                className="senja-input"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
              />
            </div>

            <button type="submit" className="btn-senja" disabled={loading}>
              {loading ? 'Memproses...' : 'Masuk'}
            </button>
          </form>

          <div style={{ textAlign: 'center', marginTop: '18px', fontSize: '14px' }}>
            <div
              onClick={() => router.push('/register')}
              style={{ fontWeight: 700, color: '#111', textDecoration: 'underline', cursor: 'pointer', marginBottom: '8px' }}
            >
              Daftar akun baru
            </div>
            <span style={{ color: '#666', fontSize: '13px' }}>
              Lupa password? Minta Kasir untuk meresetnya.
            </span>
          </div>
        </div>

        <IonToast
          isOpen={toast.show}
          message={toast.msg}
          duration={2500}
          color="danger"
          onDidDismiss={() => setToast({ ...toast, show: false })}
        />
      </IonContent>
    </IonPage>
  );
};

export default Login;
