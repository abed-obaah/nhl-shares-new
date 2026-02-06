<x-layout title="Learn - NHL IceShares">
    <div class="container" style="padding: 4rem 0;">
        <div style="max-width: 800px; margin: 0 auto;">
            <h1 style="text-align: center; margin-bottom: 2rem;">What Is NHL IceShares?</h1>

            <section style="margin-bottom: 4rem;">
                <h2
                    style="font-size: 2rem; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 1rem; margin-bottom: 1.5rem;">
                    Built for Fans. Backed by Real NHL Inventory.</h2>
                <p class="text-muted" style="font-size: 1.1rem;">
                    Some of the NHL’s most valuable digital real estate is now accessible in share form. For the first
                    time, fans can own a piece of the revenue engine that powers the game.
                    We have tokenized official advertising slots including:
                </p>
                <ul class="text-muted" style="font-size: 1.1rem; margin-top: 1rem; list-style-type: none; padding: 0;">
                    <li style="margin-bottom: 0.5rem;">✨ <strong>Virtual On-Ice Logos</strong></li>
                    <li style="margin-bottom: 0.5rem;">🏒 <strong>Digitally Enhanced Dasherboards (DED)</strong></li>
                    <li style="margin-bottom: 0.5rem;">🥅 <strong>Goal Flash Virtual Glass Overlay</strong></li>
                    <li style="margin-bottom: 0.5rem;">📱 <strong>Social Media & Highlight Sponsorships</strong></li>
                </ul>
            </section>

            <section style="margin-bottom: 4rem;">
                <h2
                    style="font-size: 2rem; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 1rem; margin-bottom: 1.5rem;">
                    The Blockchain Behind It</h2>
                <div class="card" style="background: linear-gradient(to right, rgba(0, 188, 212, 0.05), transparent);">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        {{-- Simple Ripple/XRP icon placeholder --}}
                        <div
                            style="width: 40px; height: 40px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: black;">
                            X</div>
                        <h3 style="margin: 0;">Powered by XRP Ledger</h3>
                    </div>
                    <p class="text-muted">
                        Ripple’s blockchain powers live pricing, high-speed settlement, and tamper-proof ownership
                        registration. Every share you buy is recorded as a unique asset on the XRP Ledger, ensuring 100%
                        transparency and security.
                    </p>
                </div>
            </section>

            <section>
                <h2 style="text-align: center; margin-bottom: 2rem;">Ready to get in the game?</h2>
                <div style="text-align: center;">
                    <a href="{{ route('register') }}" class="btn btn-primary"
                        style="padding: 1rem 3rem; font-size: 1.2rem;">Start Investing</a>
                </div>
            </section>
        </div>
    </div>
</x-layout>