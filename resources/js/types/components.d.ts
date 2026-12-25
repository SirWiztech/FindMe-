import type { Component } from 'vue';

export interface CheckboxProps {
    checked: boolean;
    value?: string | number;
}

export interface DropdownProps {
    align?: 'left' | 'right';
    width?: '48';
    contentClasses?: string;
}

export interface DropdownLinkProps {
    href: string;
    icon?: Component;
}

export interface InputErrorProps {
    message?: string;
}

export interface InputLabelProps {
    value?: string;
}

export interface ModalProps {
    show?: boolean;
    maxWidth?: 'sm' | 'md' | 'lg' | 'xl' | '2xl';
    closeable?: boolean;
}

export interface NavLinkProps {
    href: string;
    active?: boolean;
    icon?: Component;
}

export interface ResponsiveNavLinkProps {
    href: string;
    active?: boolean;
    icon?: Component;
}

export interface SecondaryButtonProps {
    type?: 'button' | 'submit' | 'reset';
}

export interface LogoProps {
    size?: number;
    bg?: string;
    fg?: string;
    dot?: string;
    word?: boolean;
}
