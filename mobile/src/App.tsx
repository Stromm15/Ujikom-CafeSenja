// mobile/src/App.tsx
import { Navigate, Route, Routes } from 'react-router-dom';
import { IonApp, IonRouterOutlet, setupIonicReact } from '@ionic/react';
import { IonReactRouter } from '@ionic/react-router';

import '@ionic/react/css/core.css';
import '@ionic/react/css/normalize.css';
import '@ionic/react/css/structure.css';
import '@ionic/react/css/typography.css';

import Login from './pages/Login';
import Register from './pages/Register';
import GantiPassword from './pages/GantiPassword';
import Pesan from './pages/Pesan';
import PesananSaya from './pages/PesananSaya';

setupIonicReact();

const App: React.FC = () => (
  <IonApp>
    <IonReactRouter>
      <IonRouterOutlet>
        <Routes>
          <Route path="/login" element={<Login />} />
          <Route path="/register" element={<Register />} />
          <Route path="/ganti-password" element={<GantiPassword />} />
          <Route path="/pesan" element={<Pesan />} />
          <Route path="/pesanan-saya" element={<PesananSaya />} />
          <Route path="/" element={<Navigate to="/login" replace />} />
        </Routes>
      </IonRouterOutlet>
    </IonReactRouter>
  </IonApp>
);

export default App;
