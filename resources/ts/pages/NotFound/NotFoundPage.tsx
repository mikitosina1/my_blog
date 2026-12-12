import {Link} from 'react-router-dom';
import {ArrowLeft, Compass} from 'lucide-react';
import TranslationService from '@/services/TranslationService';

import './NotFoundPage.scss';

export default function NotFoundPage() {
    return <section className="not-found-page">
        <div className="not-found-page__card">
            <span className="not-found-page__icon"><Compass size={28}/></span>
            <p className="not-found-page__code">404</p>
            <h1>{TranslationService.t('errors.page_not_found_title')}</h1>
            <p className="not-found-page__description">{TranslationService.t('errors.page_not_found_description')}</p>
            <Link to="/" className="not-found-page__home"><ArrowLeft size={17}/>{TranslationService.t('errors.back_home')}</Link>
        </div>
    </section>;
}
