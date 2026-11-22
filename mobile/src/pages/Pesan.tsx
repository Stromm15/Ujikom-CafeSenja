import React, { useState } from 'react';
import { IonContent, IonFooter, IonPage, IonToast, useIonRouter, useIonViewWillEnter } from '@ionic/react';
import { apiFetch } from '../config/api';
import '../theme/senja.css';

interface MenuItem {
  id: number;
  nama: string;
  harga_jual: number;
  status: string; // 'Tersedia' atau 'Habis'
}

const Pesan: React.FC = () => {
  const router = useIonRouter();
  const [menus, setMenus] = useState<MenuItem[]>([]);
  const [nomorMeja, setNomorMeja] = useState<string>('');
  const [metodeBayar, setMetodeBayar] = useState<string>('Tunai');
  const [cart, setCart] = useState<{ [menuId: number]: number }>({});
  const [loading, setLoading] = useState(false);
  const [toast, setToast] = useState({ show: false, msg: '', color: 'danger' });

  // Ambil daftar menu setiap kali halaman ini dibuka
  useIonViewWillEnter(() => {
    loadMenus();
  });

  const loadMenus = async () => {
    try {
      const res = await apiFetch('/menus');
      setMenus(res.data || res);
    } catch (err: any) {
      setToast({ show: true, msg: err.message, color: 'danger' });
    }
  };

  const ubahQty = (menuId: number, delta: number) => {
    setCart((prev) => {
      const current = prev[menuId] || 0;
      const next = Math.max(0, current + delta);
      return { ...prev, [menuId]: next };
    });
  };

  // Hitung subtotal sementara di layar
  const subtotal = menus.reduce((total, item) => {
    const qty = cart[item.id] || 0;
    return total + item.harga_jual * qty;
  }, 0);

  const handlePesan = async () => {
    const mejaInt = parseInt(nomorMeja, 10);
    if (!mejaInt || mejaInt < 1 || mejaInt > 10) {
      return setToast({ show: true, msg: 'Pilih nomor meja 1 sampai 10.', color: 'danger' });
    }

    const items = Object.entries(cart)
      .filter(([_, qty]) => qty > 0)
      .map(([menuId, qty]) => ({
        menu_id: Number(menuId),
        jumlah: qty,
      }));

    if (items.length === 0) {
      return setToast({ show: true, msg: 'Pilih minimal 1 menu terlebih dahulu.', color: 'danger' });
    }

    setLoading(true);
    try {
      await apiFetch('/pesanan', {
        method: 'POST',
        body: JSON.stringify({
          nomor_meja: mejaInt,
          metode_bayar: metodeBayar,
          items,
        }),
      });

      setCart({});
      setNomorMeja('');
      setToast({ show: true, msg: 'Pesanan berhasil dibuat!', color: 'success' });
      router.push('/pesanan-saya');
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
            <button className="btn-logout-outline" onClick={handleLogout}>Logout</button>
          </div>

          <h2 className="page-title">Pesan</h2>

          {/* Pilih Nomor Meja 1-10 */}
          <div className="form-group">
            <label className="form-label">Nomor meja</label>
            <select
              className="senja-input"
              value={nomorMeja}
              onChange={(e) => setNomorMeja(e.target.value)}
            >
              <option value="">Pilih no meja</option>
              {[1, 2, 3, 4, 5, 6, 7, 8, 9, 10].map((no) => (
                <option key={no} value={no}>Meja {no}</option>
              ))}
            </select>
          </div>

          {/* Daftar Menu */}
          <div style={{ marginTop: '16px', marginBottom: '16px' }}>
            {menus.map((menu) => {
              const isHabis = menu.status?.toLowerCase() === 'habis';
              const qty = cart[menu.id] || 0;

              return (
                <div key={menu.id} className={`menu-card ${isHabis ? 'habis' : ''}`}>
                  <div>
                    <div style={{ fontWeight: 700, fontSize: '15px' }}>{menu.nama}</div>
                    <div style={{ fontSize: '13px', color: '#555', marginTop: '2px' }}>
                      Rp{Number(menu.harga_jual).toLocaleString('id-ID')}
                      {isHabis && <strong style={{ color: '#dc2626' }}> | Habis</strong>}
                    </div>
                  </div>

                  <div className="qty-control">
                    <button
                      type="button"
                      className="btn-qty"
                      disabled={isHabis || qty === 0}
                      onClick={() => ubahQty(menu.id, -1)}
                    >
                      -
                    </button>
                    <span style={{ fontWeight: 700, minWidth: '16px', textAlign: 'center' }}>{qty}</span>
                    <button
                      type="button"
                      className="btn-qty"
                      disabled={isHabis}
                      onClick={() => ubahQty(menu.id, 1)}
                    >
                      +
                    </button>
                  </div>
                </div>
              );
            })}
          </div>

          {/* Subtotal & Metode Bayar */}
          <div className="struk-row" style={{ fontWeight: 700, fontSize: '16px', marginTop: '12px' }}>
            <span>Total (Sebelum Service & Pajak)</span>
            <span>Rp{subtotal.toLocaleString('id-ID')}</span>
          </div>

          <div style={{ marginTop: '14px' }}>
            <label className="form-label">Metode bayar</label>
            <div className="metode-grid">
              {['Tunai', 'QRIS'].map((m) => (
                <button
                  key={m}
                  type="button"
                  className={`btn-metode ${metodeBayar === m ? 'active' : ''}`}
                  onClick={() => setMetodeBayar(m)}
                >
                  {m}
                </button>
              ))}
            </div>
          </div>

          <button type="button" className="btn-senja" onClick={handlePesan} disabled={loading}>
            {loading ? 'Mengirim pesanan...' : 'Pesan Sekarang'}
          </button>
        </div>

        <IonToast
          isOpen={toast.show}
          message={toast.msg}
          duration={3000}
          color={toast.color}
          onDidDismiss={() => setToast({ ...toast, show: false })}
        />
      </IonContent>

      {/* Navigasi Bawah Sesuai Mockup */}
      <IonFooter>
        <div className="bottom-nav">
          <button className="nav-item" onClick={() => router.push('/ganti-password')}>
            Ganti Password
          </button>
          <button className="nav-item active" onClick={() => router.push('/pesan')}>
            Pesan
          </button>
          <button className="nav-item" onClick={() => router.push('/pesanan-saya')}>
            Pesanan saya
          </button>
        </div>
      </IonFooter>
    </IonPage>
  );
};

export default Pesan;
