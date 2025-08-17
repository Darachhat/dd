import { LucideIcon } from 'lucide-react';
import type { Config } from 'ziggy-js';
import './generated';

// Re-export the generated types with proper structure
export namespace App {
    export namespace Data {
        export type ContactData = App.Data.ContactData;
        export type MediaData = App.Data.MediaData;
        export type PaginatedResponseData = App.Data.PaginatedResponseData;
        export type PaginationMetaData = App.Data.PaginationMetaData;
        export type ProjectData = App.Data.ProjectData;
    }

    export namespace Enums {
        export type CategoryEnum = App.Enums.CategoryEnum;
        export type ContactStatusEnum = App.Enums.ContactStatusEnum;
        export type DesignSubcategoryEnum = App.Enums.DesignSubcategoryEnum;
    }
}

// Additional custom types for your application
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

export interface InertiaProps<T = {}> extends PageProps {
    [key: string]: any;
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
    [key: string]: unknown; // This allows for additional properties...
}

