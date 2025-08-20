import { useEffect } from 'react';
import { Head } from '@inertiajs/react';
import AppLayout from '@/layouts/AppLayout';
import Hero from '@/components/Home/Hero';
import Departments from '@/components/Home/Departments';
import WhyChooseUs from '@/components/Home/WhyChooseUs';
import HowToSubmit from '@/components/Home/HowToSubmit';
import AfterBooking from '@/components/Home/AfterBooking';
import AboutUs from '@/components/Home/AboutUs';
export default function Home() {

    return (
        <AppLayout>
            <Head title="GST Creative Studio" />

            <Hero />
            <Departments />
            <WhyChooseUs />
            <HowToSubmit />
            <AfterBooking />
            <AboutUs />
        </AppLayout>
    );
}
