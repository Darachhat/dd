import { ReactNode } from 'react';
import { Link } from '@inertiajs/react';
import { Button } from '@headlessui/react';
import Navbar from '@/components/App/Navbar';

interface AppLayoutProps {
    children: ReactNode;
}

export default function AppLayout({ children }: AppLayoutProps) {
    return (
        <div className="min-h-screen bg-gradient-to-b from-indigo-700 to-purple-900">
            {/* Navbar */}
            <Navbar/>

            {/* Main Content */}
            <main>{children}</main>

            {/* Footer */}
            <footer className="bg-gray-300 py-8">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <p className="text-gray-600">
                        © 2025 Creative Studio. All rights reserved.
                    </p>
                </div>
            </footer>
        </div>
    );
}
