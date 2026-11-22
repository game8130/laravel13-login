export type AuthUser = {
    id: number;
    name: string;
    email: string;
    avatar: string;
};

export type Auth = {
    user: AuthUser | null;
};

export type Flash = {
    success: string | null;
    error: string | null;
};
