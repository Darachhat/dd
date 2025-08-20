import { Link } from '@inertiajs/react';

export default function AboutUs() {
    return (
        <section id="about" className="py-20">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 className="text-4xl font-bold text-gray-900 mb-8">
                    About Us
                </h2>
                <div className="max-w-4xl mx-auto">
                    <p className="text-xl text-gray-600 mb-8">
                        We are a creative team with years of experience in digital design.
                    </p>
                    <p className="text-lg text-gray-600 mb-8">
                        GST Creative Studio has been delivering exceptional design solutions since our founding.
                        Our team of talented designers, video editors, and web developers work together to bring
                        your creative visions to life. We specialize in creating impactful designs that help
                        businesses stand out in today's competitive market.
                    </p>

                    {/* Stats or highlights */}
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                        <div className="text-center">
                            <div className="text-3xl font-bold text-blue-600 mb-2">500+</div>
                            <div className="text-gray-600">Projects Completed</div>
                        </div>
                        <div className="text-center">
                            <div className="text-3xl font-bold text-blue-600 mb-2">5+</div>
                            <div className="text-gray-600">Years Experience</div>
                        </div>
                        <div className="text-center">
                            <div className="text-3xl font-bold text-blue-600 mb-2">100%</div>
                            <div className="text-gray-600">Client Satisfaction</div>
                        </div>
                    </div>
                </div>

                <Link
                    href="/contact"
                    className="inline-block bg-gray-900 text-white px-8 py-3 rounded-lg text-lg font-semibold hover:bg-gray-800 transition-colors"
                >
                    Contact us
                </Link>
            </div>
        </section>
    );
}
