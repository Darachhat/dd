
export type PaginatedCollection<T extends object> = {
    data: T[];
    meta: {
        current_page: number;
        first_page_url: string | null;
        from: number | null;
        last_page: number;
        last_page_url: string | null;
        next_page_url: string | null;
        path: string;
        per_page: number;
        prev_page_url: string | null;
        to: number | null;
        total: number;
    };
    links: {
        url: string | null;
        label: string;
        active: boolean;
    }[];
};
