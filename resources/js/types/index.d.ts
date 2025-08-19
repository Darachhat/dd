import { LucideIcon } from 'lucide-react';
import type { Config } from 'ziggy-js';
import './generated';


export interface PageProps {
    auth: {
        user: {
            id: number;
            name: string;
            email: string;
        };
    };
    flash: {
        success?: string;
        error?: string;
    };
}

export interface InertiaProps<T = Record<string, unknown>> extends PageProps {
    props?: T;
    [key: string]: unknown;
}


// Utility types
export type ApiResponse<T> = {
    data: T;
    message: string;
    success: boolean;
};

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavGroup {
    title: string;
    items: NavItem[];
}

export interface NavItem {
    title: string;
    href: string;
    icon?: LucideIcon | null;
    isActive?: boolean;
}

export interface SharedData {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    ziggy: Config & { location: string };
    sidebarOpen: boolean;
    [key: string]: unknown;
}

export interface User {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
    [key: string]: unknown;
}

