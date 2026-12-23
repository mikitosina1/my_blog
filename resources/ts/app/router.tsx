import {createBrowserRouter, type RouteObject} from 'react-router-dom';

import AppLayout from '@/layouts/AppLayout';

import About from '@/pages/About/About';
import Home from '@/pages/Home/Home';
import {LoginPage, RegisterPage, ProfilePage, SettingsPage} from '@/pages/Auth/AuthPages';
import NotFoundPage from '@/pages/NotFound/NotFoundPage';
import LegalPages from '@/pages/Legal/LegalPages';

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
    {path: 'impressum', element: <LegalPages page="impressum"/>, handle: {title: 'legal.impressum_title'}},
    {path: 'datenschutz', element: <LegalPages page="privacy"/>, handle: {title: 'legal.privacy_title'}},
    {path: 'login', element: <LoginPage/>, handle: {title: 'user_cloud.login'}},
    {path: 'register', element: <RegisterPage/>, handle: {title: 'user_cloud.register'}},
    {path: 'profile', element: <ProfilePage/>, handle: {title: 'user_cloud.profile'}},
    {path: 'settings', element: <SettingsPage/>, handle: {title: 'auth.security_title'}},
];

export default function createAppRouter(enabledModules: string[]) {
    const moduleRoutes: RouteObject[] = modules.flatMap(
        (module) => enabledModules.includes(module.id) ? module.routes ?? [] : [],
    );

    return createBrowserRouter([
        {
            path: '/',
            element: <AppLayout/>,
            children: [
                ...coreRoutes,
                ...moduleRoutes,
                {path: '*', element: <NotFoundPage/>},
            ],
        },
    ]);
}
