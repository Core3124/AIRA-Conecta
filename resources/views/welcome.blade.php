<!DOCTYPE html>
<html lang="es">
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>AIRA-Conecta</title>

        @fonts

        <style>
            @media (prefers-reduced-motion: no-preference) {
                html { scroll-behavior: smooth; }
            }
            #especialidades, #contacto { scroll-margin-top: 1rem; }
        </style>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */ @layer properties{@supports (((-webkit-hyphens:none)) and (not (margin-trim:inline))) or ((-moz-orient:inline) and (not (color:rgb(from red r g b)))){*,:before,:after,::backdrop{--tw-translate-x:0;--tw-translate-y:0;--tw-translate-z:0;--tw-rotate-x:initial;--tw-rotate-y:initial;--tw-rotate-z:initial;--tw-skew-x:initial;--tw-skew-y:initial;--tw-space-x-reverse:0;--tw-border-style:solid;--tw-leading:initial;--tw-font-weight:initial;--tw-tracking:initial;--tw-shadow:0 0 #0000;--tw-shadow-color:initial;--tw-shadow-alpha:100%;--tw-inset-shadow:0 0 #0000;--tw-inset-shadow-color:initial;--tw-inset-shadow-alpha:100%;--tw-ring-color:initial;--tw-ring-shadow:0 0 #0000;--tw-inset-ring-color:initial;--tw-inset-ring-shadow:0 0 #0000;--tw-ring-inset:initial;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-offset-shadow:0 0 #0000;--tw-blur:initial;--tw-brightness:initial;--tw-contrast:initial;--tw-grayscale:initial;--tw-hue-rotate:initial;--tw-invert:initial;--tw-opacity:initial;--tw-saturate:initial;--tw-sepia:initial;--tw-drop-shadow:initial;--tw-drop-shadow-color:initial;--tw-drop-shadow-alpha:100%;--tw-drop-shadow-size:initial;--tw-duration:initial;--tw-ease:initial;--tw-content:""}}}@layer theme{:root,:host{--font-sans:"Instrument Sans", ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";--font-serif:ui-serif, Georgia, Cambria, "Times New Roman", Times, serif;--font-mono:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;--color-red-50:oklch(97.1% .013 17.38);--color-red-100:oklch(93.6% .032 17.717);--color-red-200:oklch(88.5% .062 18.334);--color-red-300:oklch(80.8% .114 19.571);--color-red-400:oklch(70.4% .191 22.216);--color-red-500:oklch(63.7% .237 25.331);--color-red-600:oklch(57.7% .245 27.325);--color-red-700:oklch(50.5% .213 27.518);--color-red-800:oklch(44.4% .177 26.899);--color-red-900:oklch(39.6% .141 25.723);--color-red-950:oklch(25.8% .092 26.042);--color-orange-50:oklch(98% .016 73.684);--color-orange-100:oklch(95.4% .038 75.164);--color-orange-200:oklch(90.1% .076 70.697);--color-orange-300:oklch(83.7% .128 66.29);--color-orange-400:oklch(75% .183 55.934);--color-orange-500:oklch(70.5% .213 47.604);--color-orange-600:oklch(64.6% .222 41.116);--color-orange-700:oklch(55.3% .195 38.402);--color-orange-800:oklch(47% .157 37.304);--color-orange-900:oklch(40.8% .123 38.172);--color-orange-950:oklch(26.6% .079 36.259);--color-amber-50:oklch(98.7% .022 95.277);--color-amber-100:oklch(96.2% .059 95.617);--color-amber-200:oklch(92.4% .12 95.746);--color-amber-300:oklch(87.9% .169 91.605);--color-amber-400:oklch(82.8% .189 84.429);--color-amber-500:oklch(76.9% .188 70.08);--color-amber-600:oklch(66.6% .179 58.318);--color-amber-700:oklch(55.5% .163 48.998);--color-amber-800:oklch(47.3% .137 46.201);--color-amber-900:oklch(41.4% .112 45.904);--color-amber-950:oklch(27.9% .077 45.635);--color-yellow-50:oklch(98.7% .026 102.212);--color-yellow-100:oklch(97.3% .071 103.193);--color-yellow-200:oklch(94.5% .129 101.54);--color-yellow-300:oklch(90.5% .182 98.111);--color-yellow-400:oklch(85.2% .199 91.936);--color-yellow-500:oklch(79.5% .184 86.047);--color-yellow-600:oklch(68.1% .162 75.834);--color-yellow-700:oklch(55.4% .135 66.442);--color-yellow-800:oklch(47.6% .114 61.907);--color-yellow-900:oklch(42.1% .095 57.708);--color-yellow-950:oklch(28.6% .066 53.813);--color-lime-50:oklch(98.6% .031 120.757);--color-lime-100:oklch(96.7% .067 122.328);--color-lime-200:oklch(93.8% .127 124.321);--color-lime-300:oklch(89.7% .196 126.665);--color-lime-400:oklch(84.1% .238 128.85);--color-lime-500:oklch(76.8% .233 130.85);--color-lime-600:oklch(64.8% .2 131.684);--color-lime-700:oklch(53.2% .157 131.589);--color-lime-800:oklch(45.3% .124 130.933);--color-lime-900:oklch(40.5% .101 131.063);--color-lime-950:oklch(27.4% .072 132.109);--color-green-50:oklch(98.2% .018 155.826);--color-green-100:oklch(96.2% .044 156.743);--color-green-200:oklch(92.5% .084 155.995);--color-green-300:oklch(87.1% .15 154.449);--color-green-400:oklch(79.2% .209 151.711);--color-green-500:oklch(72.3% .219 149.579);--color-green-600:oklch(62.7% .194 149.214);--color-green-700:oklch(52.7% .154 150.069);--color-green-800:oklch(44.8% .119 151.328);--color-green-900:oklch(39.3% .095 152.535);--color-green-950:oklch(26.6% .065 152.934);--color-emerald-50:oklch(97.9% .021 166.113);--color-emerald-100:oklch(95% .052 163.051);--color-emerald-200:oklch(90.5% .093 164.15);--color-emerald-300:oklch(84.5% .143 164.978);--color-emerald-400:oklch(76.5% .177 163.223);--color-emerald-500:oklch(69.6% .17 162.48);--color-emerald-600:oklch(59.6% .145 163.225);--color-emerald-700:oklch(50.8% .118 165.612);--color-emerald-800:oklch(43.2% .095 166.913);--color-emerald-900:oklch(37.8% .077 168.94);--color-emerald-950:oklch(26.2% .051 172.552);--color-teal-50:oklch(98.4% .014 180.72);--color-teal-100:oklch(95.3% .051 180.801);--color-teal-200:oklch(91% .096 180.426);--color-teal-300:oklch(85.5% .138 181.071);--color-teal-400:oklch(77.7% .152 181.912);--color-teal-500:oklch(70.4% .14 182.503);--color-teal-600:oklch(60% .118 184.704);--color-teal-700:oklch(51.1% .096 186.391);--color-teal-800:oklch(43.7% .078 188.216);--color-teal-900:oklch(38.6% .063 188.416);--color-teal-950:oklch(27.7% .046 192.524);--color-cyan-50:oklch(98.4% .019 200.873);--color-cyan-100:oklch(95.6% .045 203.388);--color-cyan-200:oklch(91.7% .08 205.041);--color-cyan-300:oklch(86.5% .127 207.078);--color-cyan-400:oklch(78.9% .154 211.53);--color-cyan-500:oklch(71.5% .143 215.221);--color-cyan-600:oklch(60.9% .126 221.723);--color-cyan-700:oklch(52% .105 223.128);--color-cyan-800:oklch(45% .085 224.283);--color-cyan-900:oklch(39.8% .07 227.392);--color-cyan-950:oklch(30.2% .056 229.695);--color-sky-50:oklch(97.7% .013 236.62);--color-sky-100:oklch(95.1% .026 236.824);--color-sky-200:oklch(90.1% .058 230.902);--color-sky-300:oklch(82.8% .111 230.318);--color-sky-400:oklch(74.6% .16 232.661);--color-sky-500:oklch(68.5% .169 237.323);--color-sky-600:oklch(58.8% .158 241.966);--color-sky-700:oklch(50% .134 242.749);--color-sky-800:oklch(44.3% .11 240.79);--color-sky-900:oklch(39.1% .09 240.876);--color-sky-950:oklch(29.3% .066 243.157);--color-blue-50:oklch(97% .014 254.604);--color-blue-100:oklch(93.2% .032 255.585);--color-blue-200:oklch(88.2% .059 254.128);--color-blue-300:oklch(80.9% .105 251.813);--color-blue-400:oklch(70.7% .165 254.624);--color-blue-500:oklch(62.3% .214 259.815);--color-blue-600:oklch(54.6% .245 262.881);--color-blue-700:oklch(48.8% .243 264.376);--color-blue-800:oklch(42.4% .199 265.638);--color-blue-900:oklch(37.9% .146 265.522);--color-blue-950:oklch(28.2% .091 267.935);--color-indigo-50:oklch(96.2% .018 272.314);--color-indigo-100:oklch(93% .034 272.788);--color-indigo-200:oklch(87% .065 274.039);--color-indigo-300:oklch(78.5% .115 274.713);--color-indigo-400:oklch(67.3% .182 276.935);--color-indigo-500:oklch(58.5% .233 277.117);--color-indigo-600:oklch(51.1% .262 276.966);--color-indigo-700:oklch(45.7% .24 277.023);--color-indigo-800:oklch(39.8% .195 277.366);--color-indigo-900:oklch(35.9% .144 278.697);--color-indigo-950:oklch(25.7% .09 281.288);--color-violet-50:oklch(96.9% .016 293.756);--color-violet-100:oklch(94.3% .029 294.588);--color-violet-200:oklch(89.4% .057 293.283);--color-violet-300:oklch(81.1% .111 293.571);--color-violet-400:oklch(70.2% .183 293.541);--color-violet-500:oklch(60.6% .25 292.717);--color-violet-600:oklch(54.1% .281 293.009);--color-violet-700:oklch(49.1% .27 292.581);--color-violet-800:oklch(43.2% .232 292.759);--color-violet-900:oklch(38% .189 293.745);--color-violet-950:oklch(28.3% .141 291.089);--color-purple-50:oklch(97.7% .014 308.299);--color-purple-100:oklch(94.6% .033 307.174);--color-purple-200:oklch(90.2% .063 306.703);--color-purple-300:oklch(82.7% .119 306.383);--color-purple-400:oklch(71.4% .203 305.504);--color-purple-500:oklch(62.7% .265 303.9);--color-purple-600:oklch(55.8% .288 302.321);--color-purple-700:oklch(49.6% .265 301.924);--color-purple-800:oklch(43.8% .218 303.724);--color-purple-900:oklch(38.1% .176 304.987);--color-purple-950:oklch(29.1% .149 302.717);--color-fuchsia-50:oklch(97.7% .017 320.058);--color-fuchsia-100:oklch(95.2% .037 318.852);--color-fuchsia-200:oklch(90.3% .076 319.62);--color-fuchsia-300:oklch(83.3% .145 321.434);--color-fuchsia-400:oklch(74% .238 322.16);--color-fuchsia-500:oklch(66.7% .295 322.15);--color-fuchsia-600:oklch(59.1% .293 322.896);--color-fuchsia-700:oklch(51.8% .253 323.949);--color-fuchsia-800:oklch(45.2% .211 324.591);--color-fuchsia-900:oklch(40.1% .17 325.612);--color-fuchsia-950:oklch(29.3% .136 325.661);--color-pink-50:oklch(97.1% .014 343.198);--color-pink-100:oklch(94.8% .028 342.258);--color-pink-200:oklch(89.9% .061 343.231);--color-pink-300:oklch(82.3% .12 346.018);--color-pink-400:oklch(71.8% .202 349.761);--color-pink-500:oklch(65.6% .241 354.308);--color-pink-600:oklch(59.2% .249 .584);--color-pink-700:oklch(52.5% .223 3.958);--color-pink-800:oklch(45.9% .187 3.815);--color-pink-900:oklch(40.8% .153 2.432);--color-pink-950:oklch(28.4% .109 3.907);--color-rose-50:oklch(96.9% .015 12.422);--color-rose-100:oklch(94.1% .03 12.58);--color-rose-200:oklch(89.2% .058 10.001);--color-rose-300:oklch(81% .117 11.638);--color-rose-400:oklch(71.2% .194 13.428);--color-rose-500:oklch(64.5% .246 16.439);--color-rose-600:oklch(58.6% .253 17.585);--color-rose-700:oklch(51.4% .222 16.935);--color-rose-800:oklch(45.5% .188 13.697);--color-rose-900:oklch(41% .159 10.272);--color-rose-950:oklch(27.1% .105 12.094);--color-slate-50:oklch(98.4% .003 247.858);--color-slate-100:oklch(96.8% .007 247.896);--color-slate-200:oklch(92.9% .013 255.508);--color-slate-300:oklch(86.9% .022 252.894);--color-slate-400:oklch(70.4% .04 256.788);--color-slate-500:oklch(55.4% .046 257.417);--color-slate-600:oklch(44.6% .043 257.281);--color-slate-700:oklch(37.2% .044 257.287);--color-slate-800:oklch(27.9% .041 260.031);--color-slate-900:oklch(20.8% .042 265.755);--color-slate-950:oklch(12.9% .042 264.695);--color-gray-50:oklch(98.5% .002 247.839);--color-gray-100:oklch(96.7% .003 264.542);--color-gray-200:oklch(92.8% .006 264.531);--color-gray-300:oklch(87.2% .01 258.338);--color-gray-400:oklch(70.7% .022 261.325);--color-gray-500:oklch(55.1% .027 264.364);--color-gray-600:oklch(44.6% .03 256.802);--color-gray-700:oklch(37.3% .034 259.733);--color-gray-800:oklch(27.8% .033 256.848);--color-gray-900:oklch(21% .034 264.665);--color-gray-950:oklch(13% .028 261.692);--color-zinc-50:oklch(98.5% 0 0);--color-zinc-100:oklch(96.7% .001 286.375);--color-zinc-200:oklch(92% .004 286.32);--color-zinc-300:oklch(87.1% .006 286.286);--color-zinc-400:oklch(70.5% .015 286.067);--color-zinc-500:oklch(55.2% .016 285.938);--color-zinc-600:oklch(44.2% .017 285.786);--color-zinc-700:oklch(37% .013 285.805);--color-zinc-800:oklch(27.4% .006 286.033);--color-zinc-900:oklch(21% .006 285.885);--color-zinc-950:oklch(14.1% .005 285.823);--color-neutral-50:oklch(98.5% 0 0);--color-neutral-100:oklch(97% 0 0);--color-neutral-200:oklch(92.2% 0 0);--color-neutral-300:oklch(87% 0 0);--color-neutral-400:oklch(70.8% 0 0);--color-neutral-500:oklch(55.6% 0 0);--color-neutral-600:oklch(43.9% 0 0);--color-neutral-700:oklch(37.1% 0 0);--color-neutral-800:oklch(26.9% 0 0);--color-neutral-900:oklch(20.5% 0 0);--color-neutral-950:oklch(14.5% 0 0);--color-stone-50:oklch(98.5% .001 106.423);--color-stone-100:oklch(97% .001 106.424);--color-stone-200:oklch(92.3% .003 48.717);--color-stone-300:oklch(86.9% .005 56.366);--color-stone-400:oklch(70.9% .01 56.259);--color-stone-500:oklch(55.3% .013 58.071);--color-stone-600:oklch(44.4% .011 73.639);--color-stone-700:oklch(37.4% .01 67.558);--color-stone-800:oklch(26.8% .007 34.298);--color-stone-900:oklch(21.6% .006 56.043);--color-stone-950:oklch(14.7% .004 49.25);--color-black:#000;--color-white:#fff;--spacing:.25rem;--breakpoint-sm:40rem;--breakpoint-md:48rem;--breakpoint-lg:64rem;--breakpoint-xl:80rem;--breakpoint-2xl:96rem;--container-3xs:16rem;--container-2xs:18rem;--container-xs:20rem;--container-sm:24rem;--container-md:28rem;--container-lg:32rem;--container-xl:36rem;--container-2xl:42rem;--container-3xl:48rem;--container-4xl:56rem;--container-5xl:64rem;--container-6xl:72rem;--container-7xl:80rem;--text-xs:.75rem;--text-xs--line-height:calc(1 / .75);--text-sm:.875rem;--text-sm--line-height:calc(1.25 / .875);--text-base:1rem;--text-base--line-height: 1.5 ;--text-lg:1.125rem;--text-lg--line-height:calc(1.75 / 1.125);--text-xl:1.25rem;--text-xl--line-height:calc(1.75 / 1.25);--text-2xl:1.5rem;--text-2xl--line-height:calc(2 / 1.5);--text-3xl:1.875rem;--text-3xl--line-height: 1.2 ;--text-4xl:2.25rem;--text-4xl--line-height:calc(2.5 / 2.25);--text-5xl:3rem;--text-5xl--line-height:1;--text-6xl:3.75rem;--text-6xl--line-height:1;--text-7xl:4.5rem;--text-7xl--line-height:1;--text-8xl:6rem;--text-8xl--line-height:1;--text-9xl:8rem;--text-9xl--line-height:1;--font-weight-thin:100;--font-weight-extralight:200;--font-weight-light:300;--font-weight-normal:400;--font-weight-medium:500;--font-weight-semibold:600;--font-weight-bold:700;--font-weight-extrabold:800;--font-weight-black:900;--tracking-tighter:-.05em;--tracking-tight:-.025em;--tracking-normal:0em;--tracking-wide:.025em;--tracking-wider:.05em;--tracking-widest:.1em;--leading-tight:1.25;--leading-snug:1.375;--leading-normal:1.5;--leading-relaxed:1.625;--leading-loose:2;--radius-xs:.125rem;--radius-sm:.25rem;--radius-md:.375rem;--radius-lg:.5rem;--radius-xl:.75rem;--radius-2xl:1rem;--radius-3xl:1.5rem;--radius-4xl:2rem;--shadow-2xs:0 1px #0000000d;--shadow-xs:0 1px 2px 0 #0000000d;--shadow-sm:0 1px 3px 0 #0000001a, 0 1px 2px -1px #0000001a;--shadow-md:0 4px 6px -1px #0000001a, 0 2px 4px -2px #0000001a;--shadow-lg:0 10px 15px -3px #0000001a, 0 4px 6px -4px #0000001a;--shadow-xl:0 20px 25px -5px #0000001a, 0 8px 10px -6px #0000001a;--shadow-2xl:0 25px 50px -12px #00000040;--inset-shadow-2xs:inset 0 1px #0000000d;--inset-shadow-xs:inset 0 1px 1px #0000000d;--inset-shadow-sm:inset 0 2px 4px #0000000d;--drop-shadow-xs:0 1px 1px #0000000d;--drop-shadow-sm:0 1px 2px #00000026;--drop-shadow-md:0 3px 3px #0000001f;--drop-shadow-lg:0 4px 4px #00000026;--drop-shadow-xl:0 9px 7px #0000001a;--drop-shadow-2xl:0 25px 25px #00000026;--ease-in:cubic-bezier(.4, 0, 1, 1);--ease-out:cubic-bezier(0, 0, .2, 1);--ease-in-out:cubic-bezier(.4, 0, .2, 1);--animate-spin:spin 1s linear infinite;--animate-ping:ping 1s cubic-bezier(0, 0, .2, 1) infinite;--animate-pulse:pulse 2s cubic-bezier(.4, 0, .6, 1) infinite;--animate-bounce:bounce 1s infinite;--blur-xs:4px;--blur-sm:8px;--blur-md:12px;--blur-lg:16px;--blur-xl:24px;--blur-2xl:40px;--blur-3xl:64px;--perspective-dramatic:100px;--perspective-near:300px;--perspective-normal:500px;--perspective-midrange:800px;--perspective-distant:1200px;--aspect-video:16 / 9;--default-transition-duration:.15s;--default-transition-timing-function:cubic-bezier(.4, 0, .2, 1);--default-font-family:var(--font-sans);--default-mono-font-family:var(--font-mono)}}@layer base{*,:after,:before,::backdrop{box-sizing:border-box;border:0 solid;margin:0;padding:0}::file-selector-button{box-sizing:border-box;border:0 solid;margin:0;padding:0}html,:host{-webkit-text-size-adjust:100%;tab-size:4;line-height:1.5;font-family:var(--default-font-family,ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji");font-feature-settings:var(--default-font-feature-settings,normal);font-variation-settings:var(--default-font-variation-settings,normal);-webkit-tap-highlight-color:transparent}hr{height:0;color:inherit;border-top-width:1px}abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}h1,h2,h3,h4,h5,h6{font-size:inherit;font-weight:inherit}a{color:inherit;-webkit-text-decoration:inherit;text-decoration:inherit}b,strong{font-weight:bolder}code,kbd,samp,pre{font-family:var(--default-mono-font-family,ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace);font-feature-settings:var(--default-mono-font-feature-settings,normal);font-variation-settings:var(--default-mono-font-variation-settings,normal);font-size:1em}small{font-size:80%}sub,sup{vertical-align:baseline;font-size:75%;line-height:0;position:relative}sub{bottom:-.25em}sup{top:-.5em}table{text-indent:0;border-color:inherit;border-collapse:collapse}:-moz-focusring{outline:auto}progress{vertical-align:baseline}summary{display:list-item}ol,ul,menu{list-style:none}img,svg,video,canvas,audio,iframe,embed,object{vertical-align:middle;display:block}img,video{max-width:100%;height:auto}button,input,select,optgroup,textarea{font:inherit;font-feature-settings:inherit;font-variation-settings:inherit;letter-spacing:inherit;color:inherit;opacity:1;background-color:#0000;border-radius:0}::file-selector-button{font:inherit;font-feature-settings:inherit;font-variation-settings:inherit;letter-spacing:inherit;color:inherit;opacity:1;background-color:#0000;border-radius:0}:where(select:is([multiple],[size])) optgroup{font-weight:bolder}:where(select:is([multiple],[size])) optgroup option{padding-inline-start:20px}::file-selector-button{margin-inline-end:4px}::placeholder{opacity:1}@supports (not ((-webkit-appearance:-apple-pay-button))) or (contain-intrinsic-size:1px){::placeholder{color:currentColor}@supports (color:color-mix(in lab,red,red)){::placeholder{color:color-mix(in oklab,currentcolor 50%,transparent)}}}textarea{resize:vertical}::-webkit-search-decoration{-webkit-appearance:none}::-webkit-date-and-time-value{min-height:1lh;text-align:inherit}::-webkit-datetime-edit{display:inline-flex}::-webkit-datetime-edit-fields-wrapper{padding:0}::-webkit-datetime-edit{padding-block:0}::-webkit-datetime-edit-year-field{padding-block:0}::-webkit-datetime-edit-month-field{padding-block:0}::-webkit-datetime-edit-day-field{padding-block:0}::-webkit-datetime-edit-hour-field{padding-block:0}::-webkit-datetime-edit-minute-field{padding-block:0}::-webkit-datetime-edit-second-field{padding-block:0}::-webkit-datetime-edit-millisecond-field{padding-block:0}::-webkit-datetime-edit-meridiem-field{padding-block:0}::-webkit-calendar-picker-indicator{line-height:1}:-moz-ui-invalid{box-shadow:none}button,input:where([type=button],[type=reset],[type=submit]){appearance:button}::file-selector-button{appearance:button}::-webkit-inner-spin-button{height:auto}::-webkit-outer-spin-button{height:auto}[hidden]:where(:not([hidden=until-found])){display:none!important}}@layer components;@layer utilities{.absolute{position:absolute}.fixed{position:fixed}.relative{position:relative}.static{position:static}.inset-0{inset:calc(var(--spacing) * 0)}.start{inset-inline-start:var(--spacing)}.top-0{top:calc(var(--spacing) * 0)}.right-0{right:calc(var(--spacing) * 0)}.container{width:100%}@media(min-width:40rem){.container{max-width:40rem}}@media(min-width:48rem){.container{max-width:48rem}}@media(min-width:64rem){.container{max-width:64rem}}@media(min-width:80rem){.container{max-width:80rem}}@media(min-width:96rem){.container{max-width:96rem}}.mx-auto{margin-inline:auto}.-mt-\[6\.6rem\]{margin-top:-6.6rem}.-mt-px{margin-top:-1px}.mt-2{margin-top:calc(var(--spacing) * 2)}.mt-4{margin-top:calc(var(--spacing) * 4)}.mt-6{margin-top:calc(var(--spacing) * 6)}.mt-8{margin-top:calc(var(--spacing) * 8)}.mr-2{margin-right:calc(var(--spacing) * 2)}.-mb-px{margin-bottom:-1px}.mb-1{margin-bottom:calc(var(--spacing) * 1)}.mb-2{margin-bottom:calc(var(--spacing) * 2)}.mb-4{margin-bottom:calc(var(--spacing) * 4)}.mb-6{margin-bottom:calc(var(--spacing) * 6)}.-ml-8{margin-left:calc(var(--spacing) * -8)}.-ml-px{margin-left:-1px}.ml-1{margin-left:calc(var(--spacing) * 1)}.ml-2{margin-left:calc(var(--spacing) * 2)}.ml-4{margin-left:calc(var(--spacing) * 4)}.ml-12{margin-left:calc(var(--spacing) * 12)}.contents{display:contents}.flex{display:flex}.grid{display:grid}.hidden{display:none}.inline-block{display:inline-block}.inline-flex{display:inline-flex}.table{display:table}.aspect-\[335\/364\]{aspect-ratio:335/364}.h-1{height:calc(var(--spacing) * 1)}.h-1\.5{height:calc(var(--spacing) * 1.5)}.h-2{height:calc(var(--spacing) * 2)}.h-2\.5{height:calc(var(--spacing) * 2.5)}.h-3{height:calc(var(--spacing) * 3)}.h-3\.5{height:calc(var(--spacing) * 3.5)}.h-5{height:calc(var(--spacing) * 5)}.h-8{height:calc(var(--spacing) * 8)}.h-14{height:calc(var(--spacing) * 14)}.h-14\.5{height:calc(var(--spacing) * 14.5)}.h-16{height:calc(var(--spacing) * 16)}.min-h-screen{min-height:100vh}.w-1{width:calc(var(--spacing) * 1)}.w-1\.5{width:calc(var(--spacing) * 1.5)}.w-2{width:calc(var(--spacing) * 2)}.w-2\.5{width:calc(var(--spacing) * 2.5)}.w-3{width:calc(var(--spacing) * 3)}.w-3\.5{width:calc(var(--spacing) * 3.5)}.w-5{width:calc(var(--spacing) * 5)}.w-8{width:calc(var(--spacing) * 8)}.w-\[438px\]{width:438px}.w-auto{width:auto}.w-full{width:100%}.max-w-6xl{max-width:var(--container-6xl)}.max-w-\[335px\]{max-width:335px}.max-w-none{max-width:none}.max-w-xl{max-width:var(--container-xl)}.flex-1{flex:1}.shrink-0{flex-shrink:0}.translate-y-0{--tw-translate-y:calc(var(--spacing) * 0);translate:var(--tw-translate-x) var(--tw-translate-y)}.transform{transform:var(--tw-rotate-x,) var(--tw-rotate-y,) var(--tw-rotate-z,) var(--tw-skew-x,) var(--tw-skew-y,)}.cursor-default{cursor:default}.cursor-not-allowed{cursor:not-allowed}.grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}.flex-col{flex-direction:column}.flex-col-reverse{flex-direction:column-reverse}.items-center{align-items:center}.justify-between{justify-content:space-between}.justify-center{justify-content:center}.justify-end{justify-content:flex-end}.justify-items-center{justify-items:center}.gap-2{gap:calc(var(--spacing) * 2)}.gap-3{gap:calc(var(--spacing) * 3)}.gap-4{gap:calc(var(--spacing) * 4)}:where(.space-x-1>:not(:last-child)){--tw-space-x-reverse:0;margin-inline-start:calc(calc(var(--spacing) * 1) * var(--tw-space-x-reverse));margin-inline-end:calc(calc(var(--spacing) * 1) * calc(1 - var(--tw-space-x-reverse)))}.overflow-hidden{overflow:hidden}.rounded-full{border-radius:3.40282e38px}.rounded-md{border-radius:var(--radius-md)}.rounded-sm{border-radius:var(--radius-sm)}.rounded-t-lg{border-top-left-radius:var(--radius-lg);border-top-right-radius:var(--radius-lg)}.rounded-l-md{border-top-left-radius:var(--radius-md);border-bottom-left-radius:var(--radius-md)}.rounded-r-md{border-top-right-radius:var(--radius-md);border-bottom-right-radius:var(--radius-md)}.rounded-br-lg{border-bottom-right-radius:var(--radius-lg)}.rounded-bl-lg{border-bottom-left-radius:var(--radius-lg)}.border{border-style:var(--tw-border-style);border-width:1px}.border-t{border-top-style:var(--tw-border-style);border-top-width:1px}.border-r{border-right-style:var(--tw-border-style);border-right-width:1px}.border-\[\#19140035\]{border-color:#19140035}.border-\[\#e3e3e0\]{border-color:#e3e3e0}.border-black{border-color:var(--color-black)}.border-gray-200{border-color:var(--color-gray-200)}.border-gray-300{border-color:var(--color-gray-300)}.border-gray-400{border-color:var(--color-gray-400)}.border-transparent{border-color:#0000}.bg-\[\#1b1b18\]{background-color:#1b1b18}.bg-\[\#FDFDFC\]{background-color:#fdfdfc}.bg-\[\#dbdbd7\]{background-color:#dbdbd7}.bg-\[\#fff2f2\]{background-color:#fff2f2}.bg-gray-100{background-color:var(--color-gray-100)}.bg-gray-200{background-color:var(--color-gray-200)}.bg-white{background-color:var(--color-white)}.p-6{padding:calc(var(--spacing) * 6)}.px-2{padding-inline:calc(var(--spacing) * 2)}.px-4{padding-inline:calc(var(--spacing) * 4)}.px-5{padding-inline:calc(var(--spacing) * 5)}.px-6{padding-inline:calc(var(--spacing) * 6)}.py-1{padding-block:calc(var(--spacing) * 1)}.py-1\.5{padding-block:calc(var(--spacing) * 1.5)}.py-2{padding-block:calc(var(--spacing) * 2)}.py-4{padding-block:calc(var(--spacing) * 4)}.pt-8{padding-top:calc(var(--spacing) * 8)}.pb-6{padding-bottom:calc(var(--spacing) * 6)}.pb-12{padding-bottom:calc(var(--spacing) * 12)}.text-center{text-align:center}.text-lg{font-size:var(--text-lg);line-height:var(--tw-leading,var(--text-lg--line-height))}.text-sm{font-size:var(--text-sm);line-height:var(--tw-leading,var(--text-sm--line-height))}.text-\[13px\]{font-size:13px}.leading-5{--tw-leading:calc(var(--spacing) * 5);line-height:calc(var(--spacing) * 5)}.leading-7{--tw-leading:calc(var(--spacing) * 7);line-height:calc(var(--spacing) * 7)}.leading-\[20px\]{--tw-leading:20px;line-height:20px}.leading-normal{--tw-leading:var(--leading-normal);line-height:var(--leading-normal)}.font-medium{--tw-font-weight:var(--font-weight-medium);font-weight:var(--font-weight-medium)}.font-semibold{--tw-font-weight:var(--font-weight-semibold);font-weight:var(--font-weight-semibold)}.tracking-wider{--tw-tracking:var(--tracking-wider);letter-spacing:var(--tracking-wider)}.text-\[\#1B1B18\],.text-\[\#1b1b18\]{color:#1b1b18}.text-\[\#706f6c\]{color:#706f6c}.text-\[\#F3BEC7\]{color:#f3bec7}.text-\[\#F8B803\]{color:#f8b803}.text-\[\#F53003\],.text-\[\#f53003\]{color:#f53003}.text-gray-200{color:var(--color-gray-200)}.text-gray-300{color:var(--color-gray-300)}.text-gray-400{color:var(--color-gray-400)}.text-gray-500{color:var(--color-gray-500)}.text-gray-600{color:var(--color-gray-600)}.text-gray-700{color:var(--color-gray-700)}.text-gray-800{color:var(--color-gray-800)}.text-gray-900{color:var(--color-gray-900)}.text-white{color:var(--color-white)}.uppercase{text-transform:uppercase}.underline{text-decoration-line:underline}.underline-offset-4{text-underline-offset:4px}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.opacity-100{opacity:1}.mix-blend-color{mix-blend-mode:color}.mix-blend-darken{mix-blend-mode:darken}.mix-blend-hard-light{mix-blend-mode:hard-light}.mix-blend-multiply{mix-blend-mode:multiply}.shadow{--tw-shadow:0 1px 3px 0 var(--tw-shadow-color,#0000001a), 0 1px 2px -1px var(--tw-shadow-color,#0000001a);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.shadow-\[0px_0px_1px_0px_rgba\(0\,0\,0\,0\.03\)\,0px_1px_2px_0px_rgba\(0\,0\,0\,0\.06\)\]{--tw-shadow:0px 0px 1px 0px var(--tw-shadow-color,#00000008), 0px 1px 2px 0px var(--tw-shadow-color,#0000000f);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.shadow-\[inset_0px_0px_0px_1px_rgba\(26\,26\,0\,0\.16\)\]{--tw-shadow:inset 0px 0px 0px 1px var(--tw-shadow-color,#1a1a0029);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.shadow-sm{--tw-shadow:0 1px 3px 0 var(--tw-shadow-color,#0000001a), 0 1px 2px -1px var(--tw-shadow-color,#0000001a);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.ring-gray-300{--tw-ring-color:var(--color-gray-300)}.filter{filter:var(--tw-blur,) var(--tw-brightness,) var(--tw-contrast,) var(--tw-grayscale,) var(--tw-hue-rotate,) var(--tw-invert,) var(--tw-saturate,) var(--tw-sepia,) var(--tw-drop-shadow,)}.transition{transition-property:color,background-color,border-color,outline-color,text-decoration-color,fill,stroke,--tw-gradient-from,--tw-gradient-via,--tw-gradient-to,opacity,box-shadow,transform,translate,scale,rotate,filter,-webkit-backdrop-filter,backdrop-filter,display,content-visibility,overlay,pointer-events;transition-timing-function:var(--tw-ease,var(--default-transition-timing-function));transition-duration:var(--tw-duration,var(--default-transition-duration))}.transition-all{transition-property:all;transition-timing-function:var(--tw-ease,var(--default-transition-timing-function));transition-duration:var(--tw-duration,var(--default-transition-duration))}.transition-opacity{transition-property:opacity;transition-timing-function:var(--tw-ease,var(--default-transition-timing-function));transition-duration:var(--tw-duration,var(--default-transition-duration))}.delay-200{transition-delay:.2s}.delay-300{transition-delay:.3s}.delay-400{transition-delay:.4s}.duration-150{--tw-duration:.15s;transition-duration:.15s}.duration-750{--tw-duration:.75s;transition-duration:.75s}.ease-in-out{--tw-ease:var(--ease-in-out);transition-timing-function:var(--ease-in-out)}.\[--stroke-color\:\#1B1B18\]{--stroke-color:#1b1b18}.not-has-\[nav\]\:hidden:not(:has(:is(nav))){display:none}.before\:absolute:before{content:var(--tw-content);position:absolute}.before\:top-0:before{content:var(--tw-content);top:calc(var(--spacing) * 0)}.before\:top-1\/2:before{content:var(--tw-content);top:50%}.before\:bottom-0:before{content:var(--tw-content);bottom:calc(var(--spacing) * 0)}.before\:bottom-1\/2:before{content:var(--tw-content);bottom:50%}.before\:left-\[0\.4rem\]:before{content:var(--tw-content);left:.4rem}.before\:border-l:before{content:var(--tw-content);border-left-style:var(--tw-border-style);border-left-width:1px}.before\:border-\[\#e3e3e0\]:before{content:var(--tw-content);border-color:#e3e3e0}@media(hover:hover){.hover\:border-\[\#1915014a\]:hover{border-color:#1915014a}.hover\:border-\[\#19140035\]:hover{border-color:#19140035}.hover\:border-black:hover{border-color:var(--color-black)}.hover\:bg-black:hover{background-color:var(--color-black)}.hover\:bg-gray-100:hover{background-color:var(--color-gray-100)}.hover\:text-gray-400:hover{color:var(--color-gray-400)}.hover\:text-gray-700:hover{color:var(--color-gray-700)}}.focus\:border-blue-300:focus{border-color:var(--color-blue-300)}.focus\:ring:focus{--tw-ring-shadow:var(--tw-ring-inset,) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color,currentcolor);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.focus\:outline-none:focus{--tw-outline-style:none;outline-style:none}.active\:bg-gray-100:active{background-color:var(--color-gray-100)}.active\:text-gray-500:active{color:var(--color-gray-500)}.active\:text-gray-700:active{color:var(--color-gray-700)}.active\:text-gray-800:active{color:var(--color-gray-800)}@media(min-width:40rem){.sm\:flex{display:flex}.sm\:hidden{display:none}.sm\:flex-1{flex:1}.sm\:items-center{align-items:center}.sm\:justify-between{justify-content:space-between}.sm\:justify-start{justify-content:flex-start}.sm\:gap-2{gap:calc(var(--spacing) * 2)}.sm\:px-6{padding-inline:calc(var(--spacing) * 6)}.sm\:pt-0{padding-top:calc(var(--spacing) * 0)}}@media(min-width:64rem){.lg\:mt-10{margin-top:calc(var(--spacing) * 10)}.lg\:mb-0{margin-bottom:calc(var(--spacing) * 0)}.lg\:mb-6{margin-bottom:calc(var(--spacing) * 6)}.lg\:-ml-px{margin-left:-1px}.lg\:ml-0{margin-left:calc(var(--spacing) * 0)}.lg\:block{display:block}.lg\:aspect-auto{aspect-ratio:auto}.lg\:w-\[438px\]{width:438px}.lg\:max-w-4xl{max-width:var(--container-4xl)}.lg\:grow{flex-grow:1}.lg\:flex-row{flex-direction:row}.lg\:justify-center{justify-content:center}.lg\:rounded-t-none{border-top-left-radius:0;border-top-right-radius:0}.lg\:rounded-tl-lg{border-top-left-radius:var(--radius-lg)}.lg\:rounded-r-lg{border-top-right-radius:var(--radius-lg);border-bottom-right-radius:var(--radius-lg)}.lg\:rounded-br-none{border-bottom-right-radius:0}.lg\:p-8{padding:calc(var(--spacing) * 8)}.lg\:p-20{padding:calc(var(--spacing) * 20)}.lg\:px-8{padding-inline:calc(var(--spacing) * 8)}.lg\:pb-10{padding-bottom:calc(var(--spacing) * 10)}}.rtl\:flex-row-reverse:where(:dir(rtl),[dir=rtl],[dir=rtl] *){flex-direction:row-reverse}@media(prefers-color-scheme:dark){.dark\:border-\[\#3E3E3A\]{border-color:#3e3e3a}.dark\:border-\[\#eeeeec\]{border-color:#eeeeec}.dark\:border-gray-600{border-color:var(--color-gray-600)}.dark\:bg-\[\#0a0a0a\]{background-color:#0a0a0a}.dark\:bg-\[\#1D0002\]{background-color:#1d0002}.dark\:bg-\[\#3E3E3A\]{background-color:#3e3e3a}.dark\:bg-\[\#161615\]{background-color:#161615}.dark\:bg-\[\#eeeeec\]{background-color:#eeeeec}.dark\:bg-gray-700{background-color:var(--color-gray-700)}.dark\:bg-gray-800{background-color:var(--color-gray-800)}.dark\:bg-gray-900{background-color:var(--color-gray-900)}.dark\:text-\[\#1C1C1A\]{color:#1c1c1a}.dark\:text-\[\#4B0600\]{color:#4b0600}.dark\:text-\[\#391800\]{color:#391800}.dark\:text-\[\#733000\]{color:#733000}.dark\:text-\[\#A1A09A\]{color:#a1a09a}.dark\:text-\[\#EDEDEC\]{color:#ededec}.dark\:text-\[\#F61500\]{color:#f61500}.dark\:text-\[\#FF4433\]{color:#f43}.dark\:text-black{color:var(--color-black)}.dark\:text-gray-200{color:var(--color-gray-200)}.dark\:text-gray-300{color:var(--color-gray-300)}.dark\:text-gray-400{color:var(--color-gray-400)}.dark\:text-gray-600{color:var(--color-gray-600)}.dark\:mix-blend-hard-light{mix-blend-mode:hard-light}.dark\:mix-blend-normal{mix-blend-mode:normal}.dark\:shadow-\[inset_0px_0px_0px_1px_\#fffaed2d\]{--tw-shadow:inset 0px 0px 0px 1px var(--tw-shadow-color,#fffaed2d);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.dark\:\[--stroke-color\:\#FF750F\]{--stroke-color:#ff750f}.dark\:before\:border-\[\#3E3E3A\]:before{content:var(--tw-content);border-color:#3e3e3a}@media(hover:hover){.dark\:hover\:border-\[\#3E3E3A\]:hover{border-color:#3e3e3a}.dark\:hover\:border-\[\#62605b\]:hover{border-color:#62605b}.dark\:hover\:border-white:hover{border-color:var(--color-white)}.dark\:hover\:bg-gray-900:hover{background-color:var(--color-gray-900)}.dark\:hover\:bg-white:hover{background-color:var(--color-white)}.dark\:hover\:text-gray-200:hover{color:var(--color-gray-200)}.dark\:hover\:text-gray-300:hover{color:var(--color-gray-300)}}.dark\:focus\:border-blue-700:focus{border-color:var(--color-blue-700)}.dark\:focus\:border-blue-800:focus{border-color:var(--color-blue-800)}.dark\:active\:bg-gray-700:active{background-color:var(--color-gray-700)}.dark\:active\:text-gray-300:active{color:var(--color-gray-300)}}@starting-style{.starting\:opacity-0{opacity:0}}@media(prefers-reduced-motion:no-preference){@starting-style{.motion-safe\:starting\:-translate-x-\[26px\]{--tw-translate-x: -26px ;translate:var(--tw-translate-x) var(--tw-translate-y)}}@starting-style{.motion-safe\:starting\:-translate-x-\[51px\]{--tw-translate-x: -51px ;translate:var(--tw-translate-x) var(--tw-translate-y)}}@starting-style{.motion-safe\:starting\:-translate-x-\[78px\]{--tw-translate-x: -78px ;translate:var(--tw-translate-x) var(--tw-translate-y)}}@starting-style{.motion-safe\:starting\:-translate-x-\[102px\]{--tw-translate-x: -102px ;translate:var(--tw-translate-x) var(--tw-translate-y)}}@starting-style{.motion-safe\:starting\:translate-y-6{--tw-translate-y:calc(var(--spacing) * 6);translate:var(--tw-translate-x) var(--tw-translate-y)}}}}@property --tw-translate-x{syntax:"*";inherits:false;initial-value:0}@property --tw-translate-y{syntax:"*";inherits:false;initial-value:0}@property --tw-translate-z{syntax:"*";inherits:false;initial-value:0}@property --tw-rotate-x{syntax:"*";inherits:false}@property --tw-rotate-y{syntax:"*";inherits:false}@property --tw-rotate-z{syntax:"*";inherits:false}@property --tw-skew-x{syntax:"*";inherits:false}@property --tw-skew-y{syntax:"*";inherits:false}@property --tw-space-x-reverse{syntax:"*";inherits:false;initial-value:0}@property --tw-border-style{syntax:"*";inherits:false;initial-value:solid}@property --tw-leading{syntax:"*";inherits:false}@property --tw-font-weight{syntax:"*";inherits:false}@property --tw-tracking{syntax:"*";inherits:false}@property --tw-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-shadow-color{syntax:"*";inherits:false}@property --tw-shadow-alpha{syntax:"<percentage>";inherits:false;initial-value:100%}@property --tw-inset-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-inset-shadow-color{syntax:"*";inherits:false}@property --tw-inset-shadow-alpha{syntax:"<percentage>";inherits:false;initial-value:100%}@property --tw-ring-color{syntax:"*";inherits:false}@property --tw-ring-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-inset-ring-color{syntax:"*";inherits:false}@property --tw-inset-ring-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-ring-inset{syntax:"*";inherits:false}@property --tw-ring-offset-width{syntax:"<length>";inherits:false;initial-value:0}@property --tw-ring-offset-color{syntax:"*";inherits:false;initial-value:#fff}@property --tw-ring-offset-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-blur{syntax:"*";inherits:false}@property --tw-brightness{syntax:"*";inherits:false}@property --tw-contrast{syntax:"*";inherits:false}@property --tw-grayscale{syntax:"*";inherits:false}@property --tw-hue-rotate{syntax:"*";inherits:false}@property --tw-invert{syntax:"*";inherits:false}@property --tw-opacity{syntax:"*";inherits:false}@property --tw-saturate{syntax:"*";inherits:false}@property --tw-sepia{syntax:"*";inherits:false}@property --tw-drop-shadow{syntax:"*";inherits:false}@property --tw-drop-shadow-color{syntax:"*";inherits:false}@property --tw-drop-shadow-alpha{syntax:"<percentage>";inherits:false;initial-value:100%}@property --tw-drop-shadow-size{syntax:"*";inherits:false}@property --tw-duration{syntax:"*";inherits:false}@property --tw-ease{syntax:"*";inherits:false}@property --tw-content{syntax:"*";inherits:false;initial-value:""}@keyframes spin{to{transform:rotate(360deg)}}@keyframes ping{75%,to{opacity:0;transform:scale(2)}}@keyframes pulse{50%{opacity:.5}}@keyframes bounce{0%,to{animation-timing-function:cubic-bezier(.8,0,1,1);transform:translateY(-25%)}50%{animation-timing-function:cubic-bezier(0,0,.2,1);transform:none}}
            </style>
        @endif
    </head>
<body class="bg-[#f1f5f9]">
    <header class="bg-white border-b border-gray-100 py-5 px-8 flex items-center justify-between shadow-sm"> 
        <div class="flex items-center space-x-2">
            <div class="bg-[#2563EB] text-white p-2 rounded-xl flex items-center justify-center font-bold">
                <svg width="39" height="39" viewBox="0 0 39 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_30_21)">
                <rect width="39" height="39" rx="8" fill="#2563EB"/>
                <path d="M31.6875 16.1146L27.625 18.1459M31.6875 26.2709V16.1146L19.5 10.0209L7.3125 16.1146L11.375 18.1459L19.5 22.2084L27.625 18.1459M27.625 18.1459V26.5715C27.625 27.0427 24.9167 28.9792 19.5 28.9792C14.0833 28.9792 11.375 27.1186 11.375 26.5715V18.1459" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="white"/>
                </g>
                <defs>
                <clipPath id="clip0_30_21">
                <rect width="39" height="39" rx="8" fill="white"/>
                </clipPath>
                </defs>
                </svg>
            </div>
            <span class="text-xl font-bold tracking-tight text-gray-900">AIRA <span class="text-[#2563EB]">Conecta</span></span>
        </div>

        <nav class="hidden md:flex space-x-8 text-sm font-medium text-gray-400">
            <a href="/" class="hover:text-[#2563EB] border-b-2 border-transparent hover:border-[#2563EB] pb-1 transition-all duration-200">Inicio</a>    
            <a href="/ofertas" class="hover:text-[#2563EB] border-b-2 border-transparent hover:border-[#2563EB] pb-1 transition-all duration-200">Ofertas</a>
            <a href="#" class="hover:text-[#2563EB] border-b-2 border-transparent hover:border-[#2563EB] pb-1 transition-all duration-200">Empresas</a>
            <a href="#especialidades" class="hover:text-[#2563EB] border-b-2 border-transparent hover:border-[#2563EB] pb-1 transition-all duration-200">Especialidades</a>
            <a href="#contacto" class="hover:text-[#2563EB] border-b-2 border-transparent hover:border-[#2563EB] pb-1 transition-all duration-200">Contacto</a>
        </nav>

        <div class="flex items-center space-x-4">
            @auth
                @php
                    $usuario = auth()->user();
                    $destinoPerfil = $usuario->isAdmin() ? route('admin.ofertas.index') : route('dashboard');
                    $tituloPerfil = $usuario->isAdmin() ? 'Panel de administración' : 'Mi perfil';
                @endphp

                <a href="{{ $destinoPerfil }}" title="{{ $tituloPerfil }}" aria-label="{{ $tituloPerfil }}" class="block rounded-full hover:ring-2 hover:ring-[#2563EB] transition">
                    @if ($usuario->photo)
                        <img src="{{ asset('storage/' . $usuario->photo) }}" alt="Foto de {{ $usuario->name }}" class="w-10 h-10 rounded-full object-cover border border-gray-200">
                    @else
                        <span class="w-10 h-10 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center text-sm font-bold">
                            {{ mb_strtoupper(mb_substr($usuario->name, 0, 1)) ?: 'U' }}
                        </span>
                    @endif
                </a>
            @else
            <a href="{{ route('login') }}" class="border border-[#2563EB] text-[#2563EB] px-5 py-2 rounded-lg text-sm font-semibold hover:bg-[#2563EB] hover:text-white transition">
                Iniciar sesión
            </a>
            <a href="{{ route('register') }}" class="border border-[#2563EB] text-[#2563EB] px-5 py-2 rounded-lg text-sm font-semibold hover:bg-[#2563EB] hover:text-white transition">
                Registrarse
            </a>
            @endauth
        </div>
    </header>

    <section class="max-w-5xl mx-auto px-4 pt-12 pb-16 text-center">

        <div class="inline-block bg-[#DBEAFE] text-[#2563EB] text-xs font-semibold px-3 py-1 rounded-full mb-4">
            Oportunidades para tu futuro
        </div>
        
        <h1 class="md:text-5xl font-extrabold tracking-tight mb-4">
            Tu talento puede llevarte <br>
            <span class="text-[#2563EB]">más lejos</span>
        </h1>
        
        <p class="text-gray-500 text-base md:text-lg ">
            Conectamos estudiantes con empresas para impulsar tu futuro profesional.
        </p>

        <form method="GET" action="{{ route('ofertas.index') }}" class="bg-white p-3 rounded-2xl shadow-lg border border-gray-100 flex flex-col md:flex-row items-center gap-2 max-w-3xl mx-auto">
            <div class="flex items-center w-full px-3 text-gray-400">
                <span class="mr-2">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_33_15)">
                    <path d="M28.0001 28L21.0707 21.0707M21.0707 21.0707C22.9462 19.1952 23.9998 16.6516 23.9998 13.9993C23.9998 11.3471 22.9462 8.80344 21.0707 6.928C19.1953 5.05257 16.6517 3.99896 13.9994 3.99896C11.3471 3.99896 8.8035 5.05257 6.92807 6.928C5.05263 8.80344 3.99902 11.3471 3.99902 13.9993C3.99902 16.6516 5.05263 19.1952 6.92807 21.0707C8.8035 22.9461 11.3471 23.9997 13.9994 23.9997C16.6517 23.9997 19.1953 22.9461 21.0707 21.0707Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="black" stroke-opacity="0.5"/>
                    </g>
                    <defs>
                    <clipPath id="clip0_33_15">
                    <rect width="32" height="32" fill="white"/>
                    </clipPath>
                    </defs>
                    </svg>
                </span>
                <input type="text" name="search" aria-label="Buscar ofertas" placeholder="Puesto, empresa, especialidad o palabra clave..." class="rounded-xl focus:ring-0 w-full focus:outline-none text-gray-700 text-sm">
            </div>
            
            <div class="flex items-center gap-2 w-full md:w-auto justify-end border-t md:border-t-0 md:border-l border-gray-100 pt-2 md:pt-0 md:pl-3">
                <select name="especialidad" aria-label="Filtrar por especialidad" class="rounded-t-xl rounded-b-none focus:ring-0 bg-transparent text-sm text-gray-600 focus:outline-none cursor-pointer pr-7">
                    <option value="">Todas las especialidades</option>
                    @foreach (\App\Models\User::SPECIALTIES as $opcionEspecialidad)
                        <option value="{{ $opcionEspecialidad }}">{{ $opcionEspecialidad }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-[#2563EB] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#1D4ED8] transition w-full md:w-auto">
                    Buscar
                </button>
            </div>
        </form>
    </section>

    <section class="max-w-6xl mx-auto px-4 mb-16">
        <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <div class="flex items-start space-x-4 p-2">
                <div class="bg-[#F1F5F9] p-3 rounded-xl text-xl">
                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M23.7734 11.1438C23.7734 14.4262 21.1125 17.0871 17.8301 17.0871C14.5476 17.0871 11.8867 14.4262 11.8867 11.1438C11.8867 7.86136 14.5476 5.20044 17.8301 5.20044C21.1125 5.20044 23.7734 7.86136 23.7734 11.1438Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#2563EB"/>
                        <path d="M5.94336 31.2025V29.1224C5.94336 28.0297 6.15858 26.9477 6.57673 25.9382C6.99489 24.9287 7.60778 24.0114 8.38043 23.2388C9.15307 22.4661 10.0703 21.8532 11.0798 21.4351C12.0894 21.0169 13.1713 20.8017 14.264 20.8017H21.396C22.4887 20.8017 23.5707 21.0169 24.5802 21.4351C25.5897 21.8532 26.507 22.4661 27.2796 23.2388C28.0523 24.0114 28.6652 24.9287 29.0833 25.9382C29.5015 26.9477 29.7167 28.0297 29.7167 29.1224V31.2025H5.94336Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#2563EB"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-sm">Para estudiantes</h3>
                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">Crea tu perfil, genera tu CV y postúlate a ofertas.</p>
                </div>
            </div>

            <div class="flex items-start space-x-4 p-2">
                <div class="bg-[#F1F5F9] p-3 rounded-xl text-xl">
                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.65795 4.45752H26.0021C27.233 4.45752 28.2309 5.45536 28.2309 6.68627V28.9738C28.2309 30.2047 27.233 31.2025 26.0021 31.2025H9.65795C8.42704 31.2025 7.4292 30.2047 7.4292 28.9738V6.68627C7.4292 5.45536 8.42704 4.45752 9.65795 4.45752Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#1767E8"/>
                        <path d="M13.3726 10.4009H14.8584M20.8017 10.4009H22.2876M13.3726 16.3442H14.8584M20.8017 16.3442H22.2876M13.3726 22.2875H14.8584M20.8017 22.2875H22.2876M14.8584 31.2025V26.745H20.8017V31.2025" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#1767E8"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-sm">Para empresas</h3>
                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">Encuentra el mejor talento de forma rápida y sencilla.</p>
                </div>
            </div>

            <div class="flex items-start space-x-4 p-2">
                <div class="bg-[#F1F5F9] p-3 rounded-xl text-xl">
                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.8302 4.45752L29.7169 8.91507V17.0872C29.7169 24.0707 24.6651 28.6769 17.8302 31.2028C10.9952 28.6769 5.94336 24.0707 5.94336 17.0872V8.91507L17.8302 4.45752Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#1767E8"/>
                        <path d="M12.6296 17.8302L16.0471 21.2476L23.0306 13.8184" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#1767E8"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-sm">Para el colegio</h3>
                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">Administra la plataforma y fomenta la inserción laboral.</p>
                </div>
            </div>

            <div class="flex items-start space-x-4 p-2">
                <div class="bg-[#F1F5F9] p-3 rounded-xl text-xl">
                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.91382 32.0321V20.1454M13.8288 32.0321V14.2021M22.7438 32.0321V8.25878M31.6588 32.0321V5.28711" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#1767E8"/>
                        <path d="M3.42798 14.2021L12.343 9.74461L19.7721 12.7163L30.173 5.28711" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#1767E8"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-sm">Mas oportunidades</h3>
                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">Conecta con tu futuro y construye tu carrera.</p>
                </div>
            </div>
            
        </div>
    </section>

<section class="max-w-6xl mx-auto px-4 pb-20">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold">Ofertas de empleo recientes</h2>
            <p class="text-sm text-gray-500 mt-0.5">Oportunidades para dar el siguiente paso en tu carrera.</p>
        </div>
        <a href="{{ route('ofertas.index') }}" class="text-sm font-semibold text-[#2563EB] hover:text-[#1D4ED8] flex items-center gap-1 transition">
            Ver todas las ofertas <span>→</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        @forelse ($recentOffers as $offer)
        <div class="bg-white border border-gray-200/80 rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between">
            <div>
                <div class="flex items-start gap-3 mb-3">
                    <div class="bg-[#DBEAFE] text-blue-600 p-3 rounded-xl flex items-center justify-center shrink-0">
                        <svg width="24" height="24" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11.4286 8.57143V4.28571C11.4286 3.14907 11.8801 2.05898 12.6838 1.25526C13.4876 0.451529 14.5776 0 15.7143 0H24.2857C25.4224 0 26.5124 0.451529 27.3162 1.25526C28.1199 2.05898 28.5714 3.14907 28.5714 4.28571V8.57143H34.2857C35.8012 8.57143 37.2547 9.17347 38.3263 10.2451C39.398 11.3167 40 12.7702 40 14.2857V34.2857C40 35.8012 39.398 37.2547 38.3263 38.3263C37.2547 39.398 35.8012 40 34.2857 40H5.71429C4.19876 40 2.74531 39.398 1.67368 38.3263C0.602039 37.2547 0 35.8012 0 34.2857V14.2857C0 12.7702 0.602039 11.3167 1.67368 10.2451C2.74531 9.17347 4.19876 8.57143 5.71429 8.57143H11.4286ZM14.2857 4.28571V8.57143H25.7143V4.28571C25.7143 3.90683 25.5638 3.54347 25.2959 3.27556C25.028 3.00765 24.6646 2.85714 24.2857 2.85714H15.7143C15.3354 2.85714 14.972 3.00765 14.7041 3.27556C14.4362 3.54347 14.2857 3.90683 14.2857 4.28571ZM2.85714 24.2857V34.2857C2.85714 35.0435 3.15816 35.7702 3.69398 36.306C4.2298 36.8418 4.95652 37.1429 5.71429 37.1429H34.2857C35.0435 37.1429 35.7702 36.8418 36.306 36.306C36.8418 35.7702 37.1429 35.0435 37.1429 34.2857V24.2857C35.9486 25.1829 34.4657 25.7143 32.8571 25.7143H22.8571V27.1429C22.8571 27.5217 22.7066 27.8851 22.4387 28.153C22.1708 28.4209 21.8075 28.5714 21.4286 28.5714H18.5714C18.1925 28.5714 17.8292 28.4209 17.5613 28.153C17.2934 27.8851 17.1429 27.5217 17.1429 27.1429V25.7143H7.14286C5.59736 25.7143 4.09354 25.213 2.85714 24.2857ZM17.1429 22.8571V21.4286C17.1429 21.0497 17.2934 20.6863 17.5613 20.4184C17.8292 20.1505 18.1925 20 18.5714 20H21.4286C21.8075 20 22.1708 20.1505 22.4387 20.4184C22.7066 20.6863 22.8571 21.0497 22.8571 21.4286V22.8571H32.8571C33.9938 22.8571 35.0839 22.4056 35.8876 21.6019C36.6913 20.7982 37.1429 19.7081 37.1429 18.5714V14.2857C37.1429 13.528 36.8418 12.8012 36.306 12.2654C35.7702 11.7296 35.0435 11.4286 34.2857 11.4286H5.71429C4.95652 11.4286 4.2298 11.7296 3.69398 12.2654C3.15816 12.8012 2.85714 13.528 2.85714 14.2857V18.5714C2.85714 19.7081 3.30867 20.7982 4.1124 21.6019C4.91613 22.4056 6.00622 22.8571 7.14286 22.8571H17.1429Z" fill="#2563EB"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-sm leading-snug">{{ $offer->title }}</h3>
                        <p class="text-xs text-gray-500">{{ $offer->company }}</p>
                    </div>
                </div>
                @if ($offer->job_type || $offer->modality)
                    <div class="mb-4">
                        <span class="inline-block bg-[#DBEAFE] text-[#2563EB] text-[11px] font-medium px-3 py-1 rounded-full">
                            {{ collect([$offer->job_type, $offer->modality])->filter()->implode(' · ') }}
                        </span>
                    </div>
                @endif
                <div class="border-t border-gray-100 pt-3 mb-3 grid grid-cols-2 text-xs text-gray-500 gap-2">
                    <div class="flex items-center gap-1.5 truncate">
                        <span>
                            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.875 6.25C11.875 9.375 7.5 13.125 7.5 13.125C7.5 13.125 3.125 9.375 3.125 6.25C3.125 5.67547 3.23816 5.10656 3.45803 4.57576C3.67789 4.04496 4.00015 3.56266 4.40641 3.15641C4.81266 2.75015 5.29496 2.42789 5.82576 2.20803C6.35656 1.98816 6.92547 1.875 7.5 1.875C8.07453 1.875 8.64344 1.98816 9.17424 2.20803C9.70504 2.42789 10.1873 2.75015 10.5936 3.15641C10.9998 3.56266 11.3221 4.04496 11.542 4.57576C11.7618 5.10656 11.875 5.67547 11.875 6.25Z" stroke-width="1.2" stroke="#7B8CA6"/>
                                <path d="M8.875 6.25C8.875 7.00939 8.25939 7.625 7.5 7.625C6.74061 7.625 6.125 7.00939 6.125 6.25C6.125 5.49061 6.74061 4.875 7.5 4.875C8.25939 4.875 8.875 5.49061 8.875 6.25Z" stroke-width="1.2" stroke="#7B8CA6"/>
                            </svg>
                        </span> <span class="truncate">{{ $offer->location ?: 'Ubicación no especificada' }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 truncate">
                        <span>
                            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3.125 4.375H11.875C12.5654 4.375 13.125 4.93464 13.125 5.625V11.875C13.125 12.5654 12.5654 13.125 11.875 13.125H3.125C2.43464 13.125 1.875 12.5654 1.875 11.875V5.625C1.875 4.93464 2.43464 4.375 3.125 4.375Z" stroke-width="1.2" stroke="#7B8CA6"/>
                                <path d="M5 4.375V2.5H10V4.375M1.875 7.5H13.125" stroke-width="1.2" stroke-linecap="round" stroke="#7B8CA6"/>
                            </svg>
                        </span> <span class="truncate">{{ $offer->specialty ?: 'Todas las especialidades' }}</span>
                    </div>
                </div>
                <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed mb-4">
                    {{ \Illuminate\Support\Str::limit($offer->description, 140) }}
                </p>
            </div>
            <a href="{{ route('ofertas.index', ['search' => $offer->title]) }}" class="text-xs font-semibold text-[#2563EB] hover:text-[#1D4ED8] flex items-center gap-1 pt-2">
                Ver más <span>→</span>
            </a>
        </div>
        @empty
            <p class="col-span-full text-sm text-gray-500 bg-white border border-gray-200/80 rounded-2xl p-6 text-center">
                Aún no hay ofertas publicadas. ¡Vuelve pronto!
            </p>
        @endforelse

    </div>
</section>

@php
    $especialidades = [
        [
            'nombre' => 'Desarrollo Web',
            'descripcion' => 'La especialidad de Desarrollo Web trata sobre el aprendizaje de la informática, la tecnología y la programación. En ella se aprende a crear páginas web, utilizar diferentes lenguajes de programación, brindar soporte a redes y equipos de comunicación, así como reparar y dar mantenimiento a computadoras. También se adquieren conocimientos sobre administración de bases de datos y el uso de paquetes de Office. Además, brinda formación en emprendimiento, lo que permite desarrollar habilidades para crear proyectos propios o trabajar en el área tecnológica.',
        ],
        [
            'nombre' => 'Contabilidad',
            'descripcion' => 'La especialidad de Contabilidad se enfoca en el manejo, control y organización del dinero y las cuentas de empresas o instituciones públicas y privadas. En ella se aprende sobre registros contables, leyes tributarias y el uso de programas informáticos relacionados con las finanzas. También prepara a los estudiantes para desempeñarse como asistentes administrativos, auxiliares contables, cajeros y analistas de créditos. Además, fomenta los valores éticos y morales, necesarios para trabajar con responsabilidad y honestidad en el manejo de recursos económicos.',
        ],
        [
            'nombre' => 'Secretariado Ejecutivo',
            'descripcion' => 'La especialidad de Secretariado Ejecutivo se enfoca en la administración y organización de oficinas, así como en la atención y el servicio al cliente. Durante la formación se aprende a manejar paquetes de Office, organizar documentos, trabajar con archivos y comunicarse adecuadamente con diferentes personas. También incluye conocimientos de lenguaje de señas y desarrolla la responsabilidad, la ética y los valores morales. Esta especialidad permite prepararse para trabajar como asistente administrativo, asistente ejecutivo, coordinador de proyectos, archivista, oficinista o secretario.',
        ],
        [
            'nombre' => 'Diseño Publicitario',
            'descripcion' => 'La especialidad de Diseño Publicitario trata sobre la creatividad, el diseño digital, el marketing y la publicidad. En ella se aprende a utilizar aplicaciones de creación digital para elaborar diseños y producir ideas publicitarias. También se desarrollan habilidades artísticas y creativas, así como conocimientos para manejar las redes sociales de empresas y aplicar estrategias de marketing y publicidad. Esta especialidad permite adquirir herramientas para comunicar ideas visualmente, crear contenido atractivo y apoyar la promoción de productos, servicios o negocios.',
        ],
    ];

    $totalEspecialidades = count($especialidades);
@endphp

<section id="especialidades" class="max-w-6xl mx-auto px-4 pb-20">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Especialidades</h2>
        <p class="text-sm text-gray-500 mt-0.5">Conoce las áreas de formación de nuestros estudiantes.</p>
    </div>

    <div x-data="carruselEspecialidades({{ $totalEspecialidades }})"
         @mouseenter="pausado = true" @mouseleave="pausado = false"
         @focusin="pausado = true" @focusout="pausado = false"
         @keydown.left="anterior()" @keydown.right="siguiente()"
         role="group" aria-roledescription="carrusel" aria-label="Especialidades"
         class="bg-white border border-gray-200/80 rounded-2xl shadow-sm p-8 md:p-12">

        <div class="grid">
            @foreach ($especialidades as $i => $especialidad)
                <article class="col-start-1 row-start-1 transition-opacity duration-500 ease-in-out {{ $i === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}"
                         :class="{ 'opacity-100': actual === {{ $i }}, 'opacity-0 pointer-events-none': actual !== {{ $i }} }"
                         :aria-hidden="actual !== {{ $i }} ? 'true' : 'false'">
                    <span class="inline-block bg-[#DBEAFE] text-[#2563EB] text-xs font-semibold px-3 py-1 rounded-full mb-5">
                        Especialidad {{ $i + 1 }} de {{ $totalEspecialidades }}
                    </span>
                    <h3 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">{{ $especialidad['nombre'] }}</h3>
                    <p class="text-base md:text-lg text-gray-600 leading-relaxed">{{ $especialidad['descripcion'] }}</p>
                </article>
            @endforeach
        </div>

        <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-100">
            <div class="flex items-center gap-2">
                @foreach ($especialidades as $i => $especialidad)
                    <button type="button" @click="ir({{ $i }})"
                            aria-label="Ver {{ $especialidad['nombre'] }}" title="{{ $especialidad['nombre'] }}"
                            class="h-2.5 rounded-full transition-all duration-300 {{ $i === 0 ? 'bg-[#2563EB] w-6' : 'bg-gray-300 w-2.5' }}"
                            :class="{ 'bg-[#2563EB] w-6': actual === {{ $i }}, 'bg-gray-300 w-2.5': actual !== {{ $i }} }"></button>
                @endforeach
            </div>

            <div class="flex items-center gap-3">
                <button type="button" @click="anterior()" aria-label="Anterior" title="Anterior"
                        class="w-10 h-10 rounded-full border border-gray-200 text-gray-500 flex items-center justify-center hover:border-[#2563EB] hover:text-[#2563EB] transition">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                <button type="button" @click="siguiente()" aria-label="Siguiente" title="Siguiente"
                        class="w-10 h-10 rounded-full border border-gray-200 text-gray-500 flex items-center justify-center hover:border-[#2563EB] hover:text-[#2563EB] transition">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>
        </div>
    </div>
</section>


@php
    $contacto = [
        'whatsapp' => '50661056144',
        'telefono' => '+506 0000 0000',
        'facebook' => 'https://www.facebook.com/tu-pagina',
        'instagram' => 'https://www.instagram.com/tu-cuenta',
    ];

    $claseContacto = 'flex items-center space-x-4 p-4 rounded-xl hover:bg-[#F1F5F9] transition';
    $claseIcono = 'bg-[#DBEAFE] text-[#2563EB] p-3 rounded-xl shrink-0';
@endphp

<section id="contacto" class="max-w-6xl mx-auto px-4 pb-20">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Contacto</h2>
        <p class="text-sm text-gray-500 mt-0.5">¿Tienes dudas? Escríbenos o síguenos en nuestras redes.</p>
    </div>

    <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2">
        <a href="https://wa.me/{{ $contacto['whatsapp'] }}" target="_blank" rel="noopener noreferrer" class="{{ $claseContacto }}">
            <span class="{{ $claseIcono }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
            </span>
            <span>
                <span class="block font-bold text-gray-900 text-sm">WhatsApp</span>
                <span class="block text-xs text-gray-500">Escríbenos un mensaje</span>
            </span>
        </a>

        <a href="tel:{{ preg_replace('/[^\d+]/', '', $contacto['telefono']) }}" class="{{ $claseContacto }}">
            <span class="{{ $claseIcono }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </span>
            <span>
                <span class="block font-bold text-gray-900 text-sm">Teléfono</span>
                <span class="block text-xs text-gray-500">{{ $contacto['telefono'] }}</span>
            </span>
        </a>

        <a href="{{ $contacto['facebook'] }}" target="_blank" rel="noopener noreferrer" class="{{ $claseContacto }}">
            <span class="{{ $claseIcono }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </span>
            <span>
                <span class="block font-bold text-gray-900 text-sm">Facebook</span>
                <span class="block text-xs text-gray-500">Síguenos en Facebook</span>
            </span>
        </a>

        <a href="{{ $contacto['instagram'] }}" target="_blank" rel="noopener noreferrer" class="{{ $claseContacto }}">
            <span class="{{ $claseIcono }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            </span>
            <span>
                <span class="block font-bold text-gray-900 text-sm">Instagram</span>
                <span class="block text-xs text-gray-500">Síguenos en Instagram</span>
            </span>
        </a>
    </div>
</section>


<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('carruselEspecialidades', (total) => ({
            actual: 0,
            total: total,
            pausado: false,
            temporizador: null,

            init() {
                this.iniciar();
            },

            iniciar() {
                clearInterval(this.temporizador);

                const reducirMovimiento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                if (reducirMovimiento || this.total < 2) {
                    return;
                }

                this.temporizador = setInterval(() => {
                    if (!this.pausado) {
                        this.siguiente(false);
                    }
                }, 8000);
            },

            siguiente(reiniciar = true) {
                this.actual = (this.actual + 1) % this.total;
                if (reiniciar) this.iniciar();
            },

            anterior() {
                this.actual = (this.actual - 1 + this.total) % this.total;
                this.iniciar();
            },

            ir(indice) {
                this.actual = indice;
                this.iniciar();
            },
        }));
    });
</script>
</body>
</html>