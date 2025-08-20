// src/components/Navbar.tsx
import React from "react";

const NavLink: React.FC<{ href?: string; children: React.ReactNode }> = ({ href = "#", children }) => (
    <a href={href} className="text-sm text-slate-800 hover:text-slate-900 transition">
        {children}
    </a>
);

const CTAButton: React.FC<React.ButtonHTMLAttributes<HTMLButtonElement>> = ({ children, ...props }) => (
    <button
        {...props}
        className={`hidden md:inline-flex items-center justify-center px-4 py-2 rounded-md bg-indigo-600 text-white shadow hover:bg-indigo-700 transition ${props.className ?? ""}`}
    >
        {children}
    </button>
);

const Navbar: React.FC = () => {
    return (
        <header className="absolute inset-x-6 top-6 z-30">
            <div className="max-w-7xl mx-auto">
                <div className="bg-white/95 backdrop-blur-sm rounded-xl shadow-lg px-6 py-3 flex items-center justify-between">
                    <div className="flex items-center space-x-6">
                        <div className="text-lg font-extrabold tracking-tight text-slate-900">GST</div>
                    </div>

                    <nav className="hidden md:flex items-end gap-8">
                        <NavLink href={route('home')}>Home</NavLink>
                        <NavLink href={route('design')}>Services</NavLink>
                        <NavLink href="#about">About us</NavLink>
                    </nav>

                    <div className="flex items-center">
                        <CTAButton>Contact us</CTAButton>

                        <button
                            aria-label="open menu"
                            className="md:hidden ml-3 inline-flex items-center justify-center rounded-md p-2 text-slate-700 hover:bg-slate-100"
                        >
                            <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeWidth={2} strokeLinecap="round" strokeLinejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </header>
    );
};

export default Navbar;
