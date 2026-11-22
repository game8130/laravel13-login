export type User = {
    id: number;
    name: string;
    email: string;
    avatar: string;
    post: number;
    followers: number;
    followings: number;
};

export type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

/** Laravel LengthAwarePaginator 序列化後的格式 */
export type Paginated<T> = {
    data: T[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
};

export type UserTotals = {
    users: number;
    post: number;
    followers: number;
    followings: number;
};
