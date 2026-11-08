export interface User {
    id: number;
    name: string;
    email: string;
    role?: 'superadmin' | 'admin' | string;
    family_branch?: string | null;
    phone?: string | null;
    email_verified_at?: string;
}

export type PageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    auth: {
        user: User;
    };
};
