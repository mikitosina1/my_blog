import {createContext, type ReactNode, useCallback, useContext, useEffect, useMemo, useState,} from 'react';

export interface User {
    id: number;
    name: string;
    lastname: string;
    date_of_birth: string | null;
    email: string;
    email_verified: boolean;
    role: string | null;
    profile_photo: string | null;
}

interface AuthContextValue {
    user: User | null;
    isAuthenticated: boolean;
    isLoading: boolean;
    logout: () => Promise<void>;
    refreshUser: () => Promise<void>;
}

const AuthContext = createContext<AuthContextValue | undefined>(
    undefined,
);

interface AuthProviderProps {
    children: ReactNode;
}

export default function AuthProvider({
                                         children,
                                     }: AuthProviderProps) {
    const [user, setUser] = useState<User | null>(null);
    const [isLoading, setIsLoading] = useState(true);

    const loadUser = useCallback(async () => {
        try {
            const response = await fetch('/api/v1/me', {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.status === 401) {
                setUser(null);
                return;
            }

            if (!response.ok) {
                console.error(
                    `Failed to load current user: ${response.status}`,
                );

                setUser(null);
                return;
            }

            const responseData: { data: User } =
                await response.json();

            setUser(responseData.data);
        } catch (error) {
            console.error(
                'Failed to load current user.',
                error,
            );

            setUser(null);
        } finally {
            setIsLoading(false);
        }
    }, []);

    useEffect(() => {
        void loadUser();
    }, [loadUser]);

    const logout = useCallback(async () => {
        const {default: api} = await import('@/services/ApiClient');
        await api.post('/api/v1/auth/logout');
        setUser(null);
    }, []);

    const refreshUser = useCallback(async () => {
        const response = await fetch('/api/v1/me', {credentials: 'same-origin', headers: {Accept: 'application/json'}});
        if (!response.ok) throw new Error('Failed to refresh user.');
        const data: {data: User} = await response.json();
        setUser(data.data);
    }, []);

    const value = useMemo<AuthContextValue>(
        () => ({
            user,
            isAuthenticated: user !== null,
            isLoading,
            logout,
            refreshUser,
        }),
        [user, isLoading, logout, refreshUser],
    );

    return (
        <AuthContext.Provider value={value}>
            {children}
        </AuthContext.Provider>
    );
}

export function useAuth(): AuthContextValue {
    const context = useContext(AuthContext);

    if (!context) {
        throw new Error(
            'useAuth must be used within an AuthProvider.',
        );
    }

    return context;
}
