import {RouterProvider} from 'react-router-dom';
import {useMemo} from 'react';

import AuthProvider from './providers/AuthProvider';
import createAppRouter from './router';
import BootstrapService from '@/services/BootstrapService';

export default function App() {
    const router = useMemo(() => createAppRouter(BootstrapService.getEnabledModules()), []);

    return (
        <AuthProvider>
            <RouterProvider router={router}/>
        </AuthProvider>
    );
}
