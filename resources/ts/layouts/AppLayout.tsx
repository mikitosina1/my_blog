import './AppLayout.scss';

import {Outlet} from 'react-router-dom';

import {AppSidebar} from '@/components/core/sidebar';
import {AppTopbar} from '@/components/core/topbar';
import {FloatingLayer} from '@/components/core/floating';

import ScrollToTop from '@/components/core/ScrollToTop';
import tr from '@/services/TranslationService';
import {Link} from 'react-router-dom';

export default function AppLayout() {
    return (
        <div className="app-layout">
            <ScrollToTop/>

            <AppSidebar/>

            <AppTopbar/>

            <main className="app-layout__content">
                <aside className="app-demo-notice" role="note">
                    <strong>{tr.t('legal.demo_notice_title')}</strong>{' '}
                    {tr.t('legal.demo_notice_text')}
                </aside>
                <Outlet/>
                <nav className="app-layout__legal-links" aria-label={tr.t('legal.nav_label')}>
                    <Link to="/impressum">{tr.t('legal.impressum')}</Link>
                    <Link to="/datenschutz">{tr.t('legal.privacy')}</Link>
                </nav>
            </main>

            <FloatingLayer/>

        </div>
    );
}
