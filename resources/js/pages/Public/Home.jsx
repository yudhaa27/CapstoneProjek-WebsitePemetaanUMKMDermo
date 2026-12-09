import { useRef } from 'react';
import DermoActivities from '../../components/public/home/DermoActivities';
import FeaturedBatik from '../../components/public/home/FeaturedBatik';
import Hero from '../../components/public/home/Hero';
import HomeCallToAction from '../../components/public/home/HomeCallToAction';
import HomeMap from '../../components/public/home/HomeMap';
import HomeStatistics from '../../components/public/home/HomeStatistics';
import useHomeAnimations from '../../hooks/useHomeAnimations';
import PublicLayout from '../../layouts/PublicLayout';
import '../../components/public/home/home.css';

export default function Home({ layout, images, totalUmkm, clusterCount, clusterCost, mapDataUrl }) {
    const contentRef = useRef(null);
    const progressRef = useRef(null);
    const backToTopRef = useRef(null);

    useHomeAnimations(contentRef, progressRef, backToTopRef);

    return (
        <>
            <PublicLayout layout={layout} contentRef={contentRef}>
                <Hero images={images} />
                <HomeStatistics totalUmkm={totalUmkm} clusterCount={clusterCount} clusterCost={clusterCost} />
                <FeaturedBatik images={images} urls={layout.urls} />
                <HomeMap images={images} urls={layout.urls} mapDataUrl={mapDataUrl} />
                <DermoActivities images={images} />
                <HomeCallToAction urls={layout.urls} />
            </PublicLayout>
            <div id="scroll-progress-bar" ref={progressRef} aria-hidden="true" />
            <button
                id="back-to-top-btn"
                ref={backToTopRef}
                type="button"
                aria-label="Kembali ke atas"
                onClick={() => {
                    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    window.scrollTo({ top: 0, behavior: reduceMotion ? 'instant' : 'smooth' });
                }}
            >
                <svg className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth="2.5">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M5 15l7-7 7 7" />
                </svg>
            </button>
        </>
    );
}
