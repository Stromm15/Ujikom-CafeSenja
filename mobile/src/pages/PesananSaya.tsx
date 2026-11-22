// mobile/src/pages/PesananSaya.tsx
import React, { useState, useEffect } from 'react';
import { IonContent, IonFooter, IonPage, IonToast, useIonRouter, useIonViewWillEnter } from '@ionic/react';
import { apiFetch } from '../config/api';
import '../theme/senja.css';

const PesananSaya: React.FC = () => {
  const router = useIonRouter();
  const [pesananList, setPesananList] = useState<any[]>([]);
  const [showKodeId, setShowKodeId] = useState<number | null>(null);
  const [toast, setToast] = useState({ show: false, msg: '' });

  const loadPesanan = async () => {
    try {
      const res = await apiFetch('/pesanan-saya');
      setPesananList(res.data || res);
    } catch (err: any) {
      setToast({ show: true, msg: err.message });
    }
  };

  useIonViewWillEnter(() => {
    loadPesanan();
  });

  useEffect(() => {
    const interval = setInterval(loadPesanan, 5000);
    return () => clearInterval(interval);
  }, []);

  const handleLogout = async () => {
    try {
      await apiFetch('/logout', { method: 'POST' });
    } catch (_) {}
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    router.push('/login', 'root', 'replace');
  };

  const labelStatus = (status: string) => {
    if (status === 'Diproses') return 'Sedang diproses';
    return status;
  };

  const getStatusStyle = (status: string) => {
    if (status === 'Selesai') {
      return { background: '#bbf7d0', color: '#111' };
    }
    if (status === 'Batal') {
      return { background: '#fecaca', color: '#111' };
    }
    return { background: '#f59e0b', color: '#111' };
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
            <button className="btn-logout-outline" onClick={handleLogout}>Logout</button>
          </div>

          <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '16px' }}>
            <h2 className="page-title" style={{ marginBottom: 0 }}>Pesanan Saya</h2>
            <button
              className="btn-logout-outline"
              style={{ background: '#ffffff' }}
              onClick={loadPesanan}
            >
              Refresh
            </button>
          </div>

          {pesananList.length === 0 ? (
            <p style={{ color: '#666', marginTop: '20px' }}>Belum ada riwayat pesanan.</p>
          ) : (
            pesananList.map((p, index) => {
              const isAktif = p.status === 'Baru' || p.status === 'Diproses';
              const isLast = index === pesananList.length - 1;

              return (
                <div
                  key={p.id}
                  style={{
                    marginTop: index === 0 ? '4px' : '22px',
                    paddingBottom: isLast ? '10px' : '24px',
                    borderBottom: isLast ? 'none' : '2px dashed #111',
                  }}
                >
                  <div
                    style={{
                      width: '100%',
                      ...getStatusStyle(p.status),
                      fontWeight: 700,
                      fontSize: '15px',
                      padding: '12px',
                      border: '1.5px solid #111',
                      borderRadius: '10px',
                      textAlign: 'center',
                      marginBottom: isAktif ? '10px' : '6px',
                    }}
                  >
                    Status Pesanan : {labelStatus(p.status)}
                  </div>

                  {isAktif && (
                    <button
                      type="button"
                      className="btn-senja"
                      style={{ marginTop: 0, marginBottom: '8px', fontSize: '15px', padding: '12px' }}
                      onClick={() => setShowKodeId(showKodeId === p.id ? null : p.id)}
                    >
                      {showKodeId === p.id ? 'Tutup kode pesanan' : 'Lihat kode pesanan'}
                    </button>
                  )}

                  <p style={{ fontSize: '12px', color: '#444', margin: '4px 0 10px 0' }}>
                    {p.status === 'Diproses'
                      ? 'Pesananmu sedang dibuat. Kasir yang mengubah status.'
                      : p.status === 'Baru'
                      ? 'Menunggu konfirmasi Kasir.'
                      : p.status === 'Selesai'
                      ? 'Pesanan selesai. Selamat menikmati!'
                      : 'Pesanan dibatalkan oleh Kasir.'}
                  </p>

                  {isAktif && showKodeId === p.id && (
                    <div className="kode-unik-card" style={{ marginBottom: '12px' }}>
                      <div style={{ fontSize: '13px', fontWeight: 600 }}>Kode Unik Anda:</div>
                      <div style={{ fontSize: '26px', fontWeight: 800, letterSpacing: '1px', margin: '6px 0' }}>
                        {p.kode_pesanan}
                      </div>
                      <div style={{ fontSize: '12px', color: '#555' }}>Tunjukkan kode unik ini pada kasir</div>
                    </div>
                  )}

                  <div className="struk-box" style={{ marginTop: 0 }}>
                    <div style={{ fontWeight: 800, fontSize: '15px' }}>
                      Struk Pesanan ({p.kode_pesanan})
                    </div>
                    <div style={{ fontSize: '13px', color: '#555', marginBottom: '10px', paddingBottom: '8px', borderBottom: '1px dashed #ccc' }}>
                      Meja {p.nomor_meja} | {p.metode_bayar}
                    </div>

                    {(p.detail_pesanans || p.detail_pesanan || p.details || []).map((item: any) => (
                      <div key={item.id} className="struk-row">
                        <span>{item.menu?.nama_menu || item.menu?.nama || 'Menu'} x{item.jumlah}</span>
                        <span>Rp{(Number(item.harga_satuan) * Number(item.jumlah)).toLocaleString('id-ID')}</span>
                      </div>
                    ))}

                    <div style={{ borderTop: '1px dashed #ccc', margin: '8px 0' }}></div>

                    <div className="struk-row">
                      <span>Subtotal</span>
                      <span>Rp{Number(p.subtotal).toLocaleString('id-ID')}</span>
                    </div>
                    <div className="struk-row">
                      <span>Service 5%</span>
                      <span>Rp{Number(p.service_charge ?? p.service ?? 0).toLocaleString('id-ID')}</span>
                    </div>
                    <div className="struk-row">
                      <span>Pajak 10%</span>
                      <span>Rp{Number(p.pajak).toLocaleString('id-ID')}</span>
                    </div>
                    <div className="struk-row" style={{ fontWeight: 800, fontSize: '16px', marginTop: '6px', paddingTop: '6px', borderTop: '1px solid #111' }}>
                      <span>Total</span>
                      <span>Rp{Number(p.total).toLocaleString('id-ID')}</span>
                    </div>
                  </div>

                  {isAktif && (
                    <p style={{ fontSize: '12px', color: '#555', marginTop: '8px', marginBottom: 0 }}>
                      Pembatalan hanya bisa dilakukan oleh Kasir.
                    </p>
                  )}
                </div>
              );
            })
          )}
        </div>

        <IonToast
          isOpen={toast.show}
          message={toast.msg}
          duration={2500}
          color="danger"
          onDidDismiss={() => setToast({ ...toast, show: false })}
        />
      </IonContent>

      <IonFooter>
        <div className="bottom-nav">
          <button className="nav-item" onClick={() => router.push('/ganti-password')}>
            Ganti Password
          </button>
          <button className="nav-item" onClick={() => router.push('/pesan')}>
            Pesan
          </button>
          <button className="nav-item active" onClick={() => router.push('/pesanan-saya')}>
            Pesanan saya
          </button>
        </div>
      </IonFooter>
    </IonPage>
  );
};

export default PesananSaya;
