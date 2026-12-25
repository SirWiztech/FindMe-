import type {
    BusinessDetails,
    BusinessListingForm,
    BusinessSummary,
    Category,
    CitySummary,
    UserListing,
} from './domain';

export interface CitiesPageProps {
    cities?: CitySummary[];
}

export interface DirectoryPageProps {
    city?: string;
    businesses?: BusinessSummary[];
    categories?: Category[];
}

export interface AddBusinessPageProps {
    categories?: Category[];
    listing?: BusinessListingForm | null;
}

export interface BusinessPageProps {
    business?: BusinessDetails;
}

export interface DownloadPageProps {
    city?: string;
    count?: number;
    url?: string;
    justJoined?: boolean;
    businessName?: string;
    email?: string | null;
    whatsappUrl?: string | null;
    target?: number;
    isReleased?: boolean;
    releasedAt?: string | null;
}

export interface AdminBatchCity {
    name: string;
    batch1: number;
    batch2: number;
    batch3: number;
    total: number;
    files: number;
}

export interface AdminOverviewPageProps {
    cities?: AdminBatchCity[];
    totals?: {
        all: number;
        batch1: number;
        batch2: number;
        batch3: number;
        listings: number;
        reports: number;
    };
    joined?: number;
    listings?: number;
    reports?: number;
}

export interface AdminFilesPageProps {
    cities?: CitySummary[];
    fallbackWhatsappUrl?: string | null;
}

export interface AdminCategoriesPageProps {
    categories?: Category[];
}

export interface AdminDirectoryBusiness {
    id: number;
    name: string;
    photo?: string | null;
    address: string;
    city?: string | null;
    category: string;
    phone: string;
    owner?: string | null;
    email?: string | null;
    ipAddress?: string | null;
    device?: string | null;
    hostDevice?: string | null;
    timezone?: string | null;
    createdAt?: string | null;
}

export interface AdminDirectoryPageProps {
    businesses?: AdminDirectoryBusiness[];
    total?: number;
    cities?: number;
}

export interface AdminSecurityEvent {
    id: number;
    ip: string;
    country?: string | null;
    region?: string | null;
    city?: string | null;
    isp?: string | null;
    device?: string | null;
    userAgent?: string | null;
    host?: string | null;
    method: string;
    path: string;
    query?: string | null;
    attackType: string;
    statusCode: number;
    createdAt?: string | null;
}

export interface AdminBlockedIp {
    id: number;
    ip: string;
    country?: string | null;
    region?: string | null;
    city?: string | null;
    isp?: string | null;
    reason?: string | null;
    attempts: number;
    blockedAt?: string | null;
    lastAttemptAt?: string | null;
}

export interface AdminSecurityPageProps {
    events?: AdminSecurityEvent[];
    blocked?: AdminBlockedIp[];
    stats?: {
        events: number;
        blocked: number;
        today: number;
        topCountry?: string | null;
    };
}

export interface LoginPageProps {
    canResetPassword?: boolean;
    status?: string;
}

export interface RegisterPageProps {
    turnstileSiteKey?: string | null;
    turnstileEnabled?: boolean;
}

export interface AdminLoginPageProps {
    status?: string;
}

export interface ForgotPasswordPageProps {
    status?: string;
}

export interface ResetPasswordPageProps {
    email: string;
    token: string;
}

export interface VerifyEmailPageProps {
    status?: string;
}

export interface ProfileEditPageProps {
    mustVerifyEmail?: boolean;
    status?: string;
    listings?: UserListing[];
}

export interface VerifyPasswordOtpPageProps {
    verified?: boolean;
}

export interface UpdateProfileInformationFormProps {
    mustVerifyEmail?: boolean;
    status?: string;
}

export interface PrivacyPolicyPageProps {
    version?: string;
    contactEmail?: string | null;
}

export interface TermsPageProps {
    version?: string;
    contactEmail?: string | null;
}
