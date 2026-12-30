<x-base-layout title="Marma Samrudhi | Kalari Marma treatment in Kerala">
@push('head')
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Mulish:wght@400;500;600;700&display=swap" rel="stylesheet">
@endpush
@push('styles')
<style>
    html{scroll-behavior:smooth}
    .ms{font-family:Mulish,sans-serif;background:#FBF4E2;color:#2E2117;overflow-x:clip}
    .wrap{max-width:76rem;margin-inline:auto;padding-inline:clamp(1.25rem,4vw,2rem)}
    .sec{padding-block:clamp(4.5rem,9vw,7.5rem)}
    .serif,.h2,h1,h3{font-family:Marcellus,serif;font-weight:400}
    .h2{font-size:clamp(2.1rem,4.2vw,3.1rem);line-height:1.2}
    .h2::after{content:"";display:block;width:5rem;height:7px;margin-top:1rem;border-block:2px solid #B8862B}
    .mid{text-align:center}.mid.h2::after{margin-inline:auto}
    .kasavu{height:16px;background:linear-gradient(#B8862B 0 8px,#FBF4E2 8px 10px,#B8862B 10px 12px,#FBF4E2 12px 13px,#B8862B 13px 14px,#FBF4E2 14px)}
    .frame{border:2px solid #B8862B;padding:.6rem;background:#FBF4E2}
    .inlay{outline:1px solid #B8862B;outline-offset:-8px}
    [x-cloak]{display:none!important}
    [id]{scroll-margin-top:5rem}
    .rv{opacity:0;translate:0 28px;transition:opacity .8s ease,translate .8s cubic-bezier(.2,.7,.2,1)}
    .rv.in{opacity:1;translate:0 0}
    @media (prefers-reduced-motion:reduce){html{scroll-behavior:auto}.ms *{transition:none!important}.rv{opacity:1;translate:none}}
</style>
@endpush

<div class="ms" x-data="marma">
    <header class="sticky top-0 z-50 border-b border-[#B8862B]/30 bg-[#FBF4E2] transition-shadow" :class="scrolled && 'shadow-lg shadow-[#17402F]/10'" @scroll.window.passive="scrolled = scrollY > 10" @keydown.escape.window="open = false; menu = false">
        <nav class="wrap flex h-[4.5rem] items-center justify-between">
            <a href="#top" class="flex items-center gap-2.5 serif text-xl text-[#17402F]"><span class="h-3 w-3 rotate-45 bg-[#B8862B]"></span>Marma Samrudhi</a>

            <div class="hidden items-center gap-1 text-sm font-semibold lg:flex">
                <div class="relative" @click.outside="menu = false" @mouseenter="menu = true" @mouseleave="menu = false">
                    <button type="button" @click="menu = true" :aria-expanded="menu" class="flex items-center gap-2 rounded px-4 py-2 hover:bg-[#17402F]/5">Treatments <span class="transition" :class="menu && 'rotate-180'">▾</span></button>
                    <div x-cloak x-show="menu" x-transition.origin.top class="absolute left-0 top-full w-[30rem] pt-3">
                        <div class="grid grid-cols-2 gap-1 rounded-lg border border-[#B8862B]/30 bg-white p-3 shadow-2xl shadow-[#17402F]/15">
                            <template x-for="c in concerns" :key="c.url">
                                <a :href="c.url" class="rounded-md p-3 transition hover:bg-[#F3E6C4]"><span class="block font-bold text-[#17402F]" x-text="c.name"></span><span class="mt-1 block text-xs font-medium leading-5 opacity-70" x-text="c.text"></span></a>
                            </template>
                        </div>
                    </div>
                </div>
                <template x-for="l in links" :key="l.href"><a :href="l.href" x-text="l.label" class="rounded px-4 py-2 hover:bg-[#17402F]/5"></a></template>
            </div>
            <a href="#contact" class="hidden rounded bg-[#17402F] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#6E2314] lg:block">Book treatment</a>

            <button type="button" class="relative h-11 w-11 rounded bg-[#17402F] lg:hidden" @click="open = !open" :aria-expanded="open" aria-label="Menu">
                <span class="absolute left-3 h-0.5 w-5 bg-white transition-all duration-300" :class="open ? 'top-[1.3rem] rotate-45' : 'top-4'"></span>
                <span class="absolute left-3 h-0.5 w-5 bg-white transition-all duration-300" :class="open ? 'top-[1.3rem] -rotate-45' : 'top-[1.65rem]'"></span>
            </button>
        </nav>

        <div x-cloak x-show="open" x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="-translate-y-4 opacity-0" x-transition:leave="transition duration-200" x-transition:leave-end="-translate-y-4 opacity-0" class="absolute inset-x-0 top-full h-[calc(100dvh-4.5rem)] overflow-y-auto bg-[#FBF4E2] px-5 pb-10 lg:hidden">
            <button type="button" @click="menu = !menu" :aria-expanded="menu" class="flex w-full justify-between border-b border-[#B8862B]/30 py-5 text-2xl font-bold">Treatments <span x-text="menu ? '−' : '+'"></span></button>
            <div x-show="menu" x-transition class="grid grid-cols-2 gap-3 py-4">
                <template x-for="c in concerns" :key="c.url"><a :href="c.url" x-text="c.name" class="rounded-md bg-white p-4 text-sm font-bold text-[#17402F] shadow-sm"></a></template>
            </div>
            <template x-for="l in links" :key="l.href"><a :href="l.href" x-text="l.label" @click="open = false" class="block border-b border-[#B8862B]/30 py-5 text-2xl font-bold"></a></template>
            <a href="#contact" @click="open = false" class="mt-8 block rounded bg-[#17402F] py-4 text-center font-bold text-white">Book treatment</a>
        </div>
    </header>

    <div class="kasavu"></div>
    <section id="top" class="wrap grid items-center gap-12 py-14 lg:grid-cols-2 lg:py-20">
        <div>
            <h1 x-reveal class="text-[clamp(2.5rem,5.5vw,4.25rem)] leading-[1.08] text-[#17402F]">Kerala’s Kalari Marma healing, made for your body</h1>
            <p x-reveal="120" class="mt-6 max-w-lg text-lg leading-8">Stay with us in Thrissur for traditional marma massage and herbal treatment, chosen by the master after examining you.</p>
            <div x-reveal="240" class="mt-9 flex flex-wrap gap-3">
                <a href="#treatments" class="rounded bg-[#17402F] px-7 py-4 font-bold text-white transition hover:-translate-y-0.5 hover:shadow-xl">Explore treatments</a>
                <a href="#packages" class="rounded border-2 border-[#17402F]/20 px-7 py-4 font-bold transition hover:border-[#17402F]">View prices</a>
            </div>
            <dl x-reveal="360" class="mt-12 grid grid-cols-3 gap-4 border-t border-[#B8862B]/40 pt-8">
                <template x-for="s in stats" :key="s.label"><div><dd class="serif text-3xl text-[#6E2314]" x-text="s.value"></dd><dt class="text-xs font-medium sm:text-sm" x-text="s.label"></dt></div></template>
            </dl>
        </div>
        <div x-reveal="200" class="relative">
            
            <img :src="photo(6187638, 1200)" alt="Back massage in progress" class="frame relative aspect-[4/5] w-full bg-[#17402F] object-cover sm:aspect-square">
        </div>
    </section>

    <section id="treatments" class="sec bg-white">
        <div class="wrap">
            <h2 x-reveal class="h2 mid text-[#17402F]">How can we help you?</h2>
            <p x-reveal="100" class="mid mx-auto mt-4 max-w-xl leading-7">Choose your concern to read about the treatment.</p>
            <div class="mt-12 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="(c, i) in concerns" :key="c.url">
                    <div x-reveal="(i % 3) * 110">
                        <a :href="c.url" class="group flex h-full flex-col overflow-hidden rounded-lg border border-[#B8862B]/25 bg-[#FBF4E2] transition duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-[#17402F]/15">
                            <div class="aspect-[4/3] overflow-hidden bg-[#17402F]"><img :src="photo(c.img, 700)" alt="" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-105"></div>
                            <div class="flex-1 p-6"><h3 class="text-xl " x-text="c.name"></h3><p class="mt-2 text-sm leading-6 opacity-80" x-text="c.text"></p><span class="mt-5 inline-block text-sm font-bold text-[#17402F]">Read more <span class="inline-block transition group-hover:translate-x-1">→</span></span></div>
                        </a>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <div class="kasavu rotate-180"></div>
    <section id="packages" class="sec bg-[#6E2314]">
        <div class="wrap">
            <h2 x-reveal class="h2 mid text-white">Packages and prices</h2>
            <p x-reveal="100" class="mid mx-auto mt-4 max-w-xl leading-7 text-white/80">Each package includes an air-conditioned 3BHK villa, mat, lagoti and treatment area.</p>
            <div class="mt-12 grid items-start gap-7 lg:grid-cols-3">
                <template x-for="(p, i) in plans" :key="p.name">
                    <article x-reveal="i * 130" x-data="{ more: false }" class="inlay rounded-lg bg-[#FBF4E2] p-8">
                        <h3 class="text-lg font-bold text-[#17402F]" x-text="p.name"></h3>
                        <p class="mt-4 serif text-4xl text-[#6E2314]"><span x-text="p.price"></span> <span class="text-sm font-medium">per day</span></p>
                        <dl class="mt-6 space-y-3 border-y border-[#B8862B]/40 py-5 text-sm">
                            <div class="flex justify-between gap-3"><dt>Daily time, with rest</dt><dd class="font-bold" x-text="p.hours + ' hours'"></dd></div>
                            <div class="flex justify-between gap-3"><dt>Course days</dt><dd class="font-bold" x-text="p.days"></dd></div>
                            <div class="flex justify-between gap-3"><dt>Booking fee</dt><dd class="font-bold" x-text="p.fee"></dd></div>
                        </dl>
                        <button type="button" @click="more = !more" :aria-expanded="more" class="mt-5 flex w-full justify-between text-sm font-bold"><span>What is included</span><span x-text="more ? '−' : '+'"></span></button>
                        <div class="grid transition-all duration-500" :class="more ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'"><ul class="overflow-hidden text-sm"><template x-for="item in p.items" :key="item"><li class="pt-3" x-text="'✓  ' + item"></li></template></ul></div>
                        <a href="#contact" class="mt-7 block rounded bg-[#17402F] py-3.5 text-center text-sm font-bold text-white transition hover:bg-[#2E2117]">Book this package</a>
                    </article>
                </template>
            </div>
        </div>
    </section>

    <div class="kasavu"></div>
    <section id="about" class="sec wrap grid items-center gap-14 md:grid-cols-2">
        <img x-reveal :src="photo(5888075, 900)" alt="Oil being applied for massage" loading="lazy" class="frame aspect-square w-full bg-[#17402F] object-cover">
        <div x-reveal="150">
            <h2 class="h2 text-[#17402F]">What is Kalari Marma?</h2>
            <p class="mt-6 leading-8">Marma are the vital spots of the body. Marma chikitsa was regarded as the backbone of the kalari, and masters taught its secrets only after a student had completed Kalaripayattu.</p>
            <p class="mt-4 leading-8">It is used to support people with joint pain and with nerve, muscle and bone complaints. Medicines differ from person to person.</p>
            <div class="mt-8 flex flex-wrap gap-2.5"><template x-for="t in therapies" :key="t"><span class="rounded bg-[#B8862B]/20 px-4 py-2 text-sm font-semibold" x-text="t"></span></template></div>
        </div>
    </section>

    <section id="faq" class="sec bg-white">
        <div class="wrap grid gap-12 lg:grid-cols-[1fr_1.6fr]">
            <h2 x-reveal class="h2 text-[#17402F]">Before you come</h2>
            <div class="space-y-3" x-data="{ on: 0 }">
                <template x-for="(f, i) in faqs" :key="f.q">
                    <div class="rounded-md bg-[#FBF4E2] px-6">
                        <button type="button" @click="on = on === i ? null : i" :aria-expanded="on === i" class="flex w-full justify-between gap-4 py-5 text-left font-bold"><span x-text="f.q"></span><span x-text="on === i ? '−' : '+'"></span></button>
                        <div class="grid transition-all duration-500" :class="on === i ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'"><div class="overflow-hidden"><p class="pb-5 leading-7" x-text="f.a"></p></div></div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <footer id="contact" class="bg-[#23170F] text-[#FBF4E2]">
        <div class="kasavu"></div>
        <div class="wrap pt-16">
            <div x-reveal class="flex flex-col items-start justify-between gap-8 rounded-lg bg-[#17402F] p-8 sm:p-12 md:flex-row md:items-center">
                <div><h2 class="text-3xl">Begin your treatment</h2><p class="mt-3 text-white/80">Tell us your concern and the dates that suit you.</p></div>
                <a href="mailto:srigurukulamkalari@gmail.com?subject=Treatment%20enquiry" class="shrink-0 rounded bg-[#B8862B] px-8 py-4 font-bold text-[#23170F] transition hover:-translate-y-0.5">Send an enquiry</a>
            </div>
            <div class="grid gap-10 py-16 text-sm sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.4fr]">
                <div><p class="text-lg font-extrabold">Marma Samrudhi</p><p class="mt-4 max-w-xs leading-7 text-white/65">Traditional Kalari Marma massage and treatment from Kerala.</p></div>
                <div><h3 class="font-bold text-[#B8862B]">Treatments</h3><template x-for="c in concerns" :key="c.url"><a :href="c.url" x-text="c.name" class="mt-3 block text-white/75 hover:text-white"></a></template></div>
                <div><h3 class="font-bold text-[#B8862B]">Explore</h3><template x-for="l in links" :key="l.href"><a :href="l.href" x-text="l.label" class="mt-3 block text-white/75 hover:text-white"></a></template></div>
                <address class="not-italic leading-7 text-white/75"><h3 class="mb-3 font-bold text-[#B8862B]">Visit us</h3>P.O. Elavally, Thrissur,<br>Kerala 680511, India<br><br>Sri Gurukulam Kalari Sangam (Reg. 458/10)<br>Sri Gurukulam Parambarya Kalarimarma Chikitsalaya Sangam (Reg. 570/11)</address>
            </div>
            <p class="border-t border-white/10 py-6 text-xs text-white/55">© {{ date('Y') }} Marma Samrudhi. Results vary. This is not a substitute for medical advice.</p>
        </div>
    </footer>
</div>
</x-base-layout>