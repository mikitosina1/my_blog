import {createBrowserRouter} from 'react-router-dom';

import AppLayout from '@/layouts/AppLayout';

import About from '@/pages/About/About';
import Home from '@/pages/Home/Home';
import {LoginPage, RegisterPage, ProfilePage, SettingsPage} from '@/pages/Auth/AuthPages';

import modules from './generated/modules';

const coreRoutes = [
    {
        index: true,
        element: <Home/>,
        handle: {
            title: 'home.title',
        },
    },
    {
        path: 'about',
        element: <About/>,
        handle: {
            title: 'about.about.title',
        },
    },
    {path: 'login', element: <LoginPage/>, handle: {title: 'user_cloud.login'}},
    {path: 'register', element: <RegisterPage/>, handle: {title: 'user_cloud.register'}},
    {path: 'profile', element: <ProfilePage/>, handle: {title: 'user_cloud.profile'}},
    {path: 'settings', element: <SettingsPage/>, handle: {title: 'auth.security_title'}},
];

const moduleRoutes = modules.flatMap(
    (module) => module.routes ?? [],
);

const router = createBrowserRouter(
    [
        {
            path: '/',
            element: <AppLayout/>,
            children: [
                ...coreRoutes,
                ...moduleRoutes,
            ],
        },
    ],
);

export default router;
