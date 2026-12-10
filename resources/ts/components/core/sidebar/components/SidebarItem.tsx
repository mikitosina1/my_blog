import {NavLink, useLocation} from 'react-router-dom';
import {useEffect, useState} from 'react';
import {ChevronDown} from 'lucide-react';

import tr from '@/services/TranslationService';
import IconService from '@/services/IconService';
import type {MenuItem} from '@/types/Menu';

interface SidebarItemProps {
    item: MenuItem;
    depth?: number;
}

export default function SidebarItem({
                                        item,
                                        depth = 0,
                                    }: SidebarItemProps) {
    const Icon = IconService.get(item.icon);
    const location = useLocation();
    const hasChildren = Boolean(item.children?.length);
    const childActive = item.children?.some(child => child.route && (location.pathname === child.route || location.pathname.startsWith(`${child.route}/`))) ?? false;
    const [expanded, setExpanded] = useState(childActive);

    useEffect(() => {
        if (childActive) setExpanded(true);
    }, [childActive]);

    if (hasChildren) {
        return <div className={`sidebar-group${childActive ? ' sidebar-group--active' : ''}`}>
            <button type="button" className={`sidebar-item sidebar-group__toggle${childActive ? ' sidebar-item--active' : ''}`} aria-expanded={expanded} onClick={() => setExpanded(value => !value)}>
                {Icon && <Icon size={19} strokeWidth={1.8} className="sidebar-item__icon"/>}
                <span className="sidebar-item__title">{tr.t(item.title)}</span>
                <ChevronDown size={16} className={`sidebar-group__chevron${expanded ? ' is-expanded' : ''}`}/>
            </button>
            {expanded && <div className="sidebar-group__children">
                {item.children?.map(child => <SidebarItem key={child.id} item={child} depth={depth + 1}/>) }
            </div>}
        </div>;
    }

    if (!item.route) return null;

    return (
        <NavLink
            to={item.route}
            end={item.route === '/'}
            className={({isActive}) =>
                `sidebar-item${depth ? ' sidebar-item--nested' : ''} ${
                    isActive
                        ? 'sidebar-item--active'
                        : ''
                }`
            }
        >
            {Icon && (
                <Icon
                    size={19}
                    strokeWidth={1.8}
                    className="sidebar-item__icon"
                />
            )}

            <span className="sidebar-item__title">
                {tr.t(item.title)}
            </span>
        </NavLink>
    );
}
