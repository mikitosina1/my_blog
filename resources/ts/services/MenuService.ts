import modules from '@/app/generated/modules';
import type {User} from '@/app/providers/AuthProvider';
import type {MenuItem} from '@/types/Menu';
import BootstrapService from './BootstrapService';

class MenuService {

    public getCoreMenu(): MenuItem[] {
        return [
            {
                id: 'home',
                title: 'aside.home',
                route: '/',
                section: 'core',
                order: 10,
                active: true,
                icon: 'home',
            },

            {
                id: 'about',
                title: 'aside.about',
                route: '/about',
                section: 'core',
                order: 20,
                active: true,
                icon: 'about',
            },
        ];
    }

    public getModuleMenu(): MenuItem[] {
        return modules.flatMap(
            (module) => BootstrapService.isModuleEnabled(module.id) ? module.navigation ?? [] : [],
        );
    }

    public getMenu(user: User | null): MenuItem[] {
        return [
            ...this.getCoreMenu(),
            ...this.getModuleMenu(),
        ]
            .map((item) => this.filterAccessible(item, user))
            .filter((item): item is MenuItem => item !== null)
            .sort((a, b) => a.order - b.order);
    }

    private filterAccessible(item: MenuItem, user: User | null): MenuItem | null {
        const children = item.children
            ?.map((child) => this.filterAccessible(child, user))
            .filter((child): child is MenuItem => child !== null)
            .sort((a, b) => a.order - b.order);

        if (!this.canAccess(item, user) && !children?.length) {
            return null;
        }

        return {...item, children};
    }

    private canAccess(
        item: MenuItem,
        user: User | null,
    ): boolean {
        if (item.requiresAuth && !user) {
            return false;
        }

        if (item.roles && item.roles.length > 0) {
            if (!user) {
                return false;
            }

            return item.roles.includes(user.role ?? '');
        }

        return true;
    }
}

export default new MenuService();
