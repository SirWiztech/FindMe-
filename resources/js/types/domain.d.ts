export interface CitySummary {
    name: string;
    count: number;
    fileId?: number | null;
    fileNumber?: number | null;
    target?: number;
    releasedAt?: string | null;
    whatsappGroupUrl?: string | null;
    downloadUrl?: string | null;
}

export interface Category {
    id?: number;
    name: string;
    slug?: string;
    icon?: string | null;
    sort_order?: number;
    businesses_count?: number;
}

export interface BusinessSummary {
    id?: number;
    name: string;
    type: string;
    group: string;
    about: string;
    area: string;
    phone?: string;
    photo?: string | null;
    gallery?: BusinessImage[];
}

export interface BusinessImage {
    url: string;
    amount?: string | null;
}

export interface UserListing {
    id: number;
    name: string;
    category: string;
    area: string;
    city?: string | null;
    photo?: string | null;
}

export interface BusinessListingProduct {
    path: string;
    url: string;
    amount?: string | null;
}

export interface BusinessListingForm {
    id: number;
    name: string;
    category: string;
    services: string;
    address: string;
    whatsapp: string;
    photo?: string | null;
    gallery?: BusinessListingProduct[];
}

export type ToastType = 'success' | 'error' | 'info';

export interface ToastNotification {
    id?: string;
    type?: ToastType;
    title: string;
    message?: string | null;
}

export interface BusinessDetails {
    id: number;
    name: string;
    type: string;
    area: string;
    city: string;
    about: string;
    address?: string;
    phone?: string;
    photo?: string | null;
    gallery?: BusinessImage[];
}
