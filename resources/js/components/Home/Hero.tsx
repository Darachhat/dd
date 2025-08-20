// src/components/Hero.tsx
import React from "react";

const CheckItem: React.FC<{ children: React.ReactNode }> = ({ children }) => (
    <li className="flex items-start gap-4">
    <span className="mt-1 flex h-6 w-6 items-center justify-center rounded-full bg-emerald-500 text-white">
      <svg className="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round">
        <path d="M20 6L9 17l-5-5" />
      </svg>
    </span>
        <span className="text-slate-100/90 leading-relaxed">{children}</span>
    </li>
);

const Hero: React.FC = () => {
    // Replace these with your real image paths
    const thumbs = [
        "/images/thumb1.jpg",
        "/images/thumb2.jpg",
        "/images/thumb3.jpg",
        "/images/thumb4.jpg",
        "/images/thumb5.jpg",
    ];

    return (
        <section className="relative overflow-hidden min-h-[760px]">
            {/* simple background gradient (no custom theme needed) */}
            <div className="absolute inset-0 bg-gradient-to-b from-indigo-600 via-indigo-700 to-purple-900 -z-10"></div>

            {/* decorative subtle circles */}
            <div className="absolute left-12 top-36 h-24 w-24 rounded-full bg-white/6 blur-sm"></div>
            <div className="absolute right-28 top-20 h-20 w-20 rounded-full bg-white/6 blur-sm"></div>
            <div className="absolute left-8 bottom-36 h-28 w-28 rounded-full bg-white/5 blur-sm"></div>

            {/* floating award badges */}
            <div className="absolute left-10 top-56 transform -translate-x-2 -rotate-6">
                <div className="bg-white rounded-md px-4 py-3 shadow-lg flex items-center gap-3">
                    <div className="h-6 w-6 rounded-full bg-indigo-600 grid place-items-center text-white font-bold">✓</div>
                    <div className="text-sm font-medium text-slate-800">Best Design Awards</div>
                </div>
            </div>

            <div className="absolute right-10 top-96 transform rotate-2">
                <div className="bg-white rounded-md px-4 py-3 shadow-lg flex items-center gap-3">
                    <div className="h-6 w-6 rounded-full bg-indigo-600 grid place-items-center text-white font-bold">✓</div>
                    <div className="text-sm font-medium text-slate-800">Best Design Awards</div>
                </div>
            </div>

            {/* content */}
            <div className="max-w-7xl mx-auto px-6 pt-32 pb-16">
                <div className="text-center max-w-3xl mx-auto">
                    <h2 className="text-2xl sm:text-5xl md:text-6xl lg:text-4xl font-extrabold text-white leading-tight drop-shadow-md">
                        Welcome to Our Creative Space
                        <span className="block">Turning Your Vision Into Reality</span>
                    </h2>

                    <p className="mt-6 text-slate-200 text-lg sm:text-xl leading-relaxed">
                        Welcome to Our Creative Space — Delivering high-quality artwork, video editing, website templates, and UI/UX design solutions tailored to bring your vision to life.
                    </p>

                    <ul className="mt-8 grid gap-4">
                        <CheckItem>Crafting creative experiences that inspire and deliver results.</CheckItem>
                        <CheckItem>Premium design, video, and web services tailored to your vision.</CheckItem>
                        <CheckItem>Transforming ideas into high-impact digital experiences.</CheckItem>
                    </ul>
                </div>

                {/* gallery thumbnails */}
                <div className="mt-12">
                    <div className="flex gap-6 overflow-x-auto py-4 px-4 scrollbar-thin scrollbar-thumb-slate-600/30">
                        {thumbs.map((src, idx) => (
                            <div
                                key={idx}
                                className="min-w-[220px] md:min-w-[260px] bg-[rgba(255,255,255,0.06)] border border-white/20 rounded-md p-1 shadow-inner"
                            >
                                <img src={src} alt={`thumb-${idx}`} className="w-full h-44 object-cover rounded-sm" />
                                <div className="mt-2 text-xs text-slate-200/80 uppercase tracking-wide px-1">Poster</div>
                            </div>
                        ))}
                    </div>

                    {/* horizontal category bar */}
                    <div className="mt-6 flex items-center justify-between text-xs text-slate-200/70 px-6">
                        <div className="flex-1 border-t border-slate-200/10"></div>
                        <div className="mx-6 flex gap-8 whitespace-nowrap">
                            <span>Poster</span>
                            <span>Artwork</span>
                            <span>Banner</span>
                            <span>Thumbnail</span>
                            <span>Intro videos</span>
                            <span>Videos</span>
                            <span>Development</span>
                            <span>UI/UX</span>
                            <span>Website templates</span>
                        </div>
                        <div className="flex-1 border-t border-slate-200/10"></div>
                    </div>
                </div>
            </div>
        </section>
    );
};

export default Hero;
