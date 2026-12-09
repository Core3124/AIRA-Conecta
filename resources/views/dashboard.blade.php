<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Perfil</title>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */ @layer properties{@supports (((-webkit-hyphens:none)) and (not (margin-trim:inline))) or ((-moz-orient:inline) and (not (color:rgb(from red r g b)))){*,:before,:after,::backdrop{--tw-translate-x:0;--tw-translate-y:0;--tw-translate-z:0;--tw-rotate-x:initial;--tw-rotate-y:initial;--tw-rotate-z:initial;--tw-skew-x:initial;--tw-skew-y:initial;--tw-space-x-reverse:0;--tw-border-style:solid;--tw-leading:initial;--tw-font-weight:initial;--tw-tracking:initial;--tw-shadow:0 0 #0000;--tw-shadow-color:initial;--tw-shadow-alpha:100%;--tw-inset-shadow:0 0 #0000;--tw-inset-shadow-color:initial;--tw-inset-shadow-alpha:100%;--tw-ring-color:initial;--tw-ring-shadow:0 0 #0000;--tw-inset-ring-color:initial;--tw-inset-ring-shadow:0 0 #0000;--tw-ring-inset:initial;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-offset-shadow:0 0 #0000;--tw-blur:initial;--tw-brightness:initial;--tw-contrast:initial;--tw-grayscale:initial;--tw-hue-rotate:initial;--tw-invert:initial;--tw-opacity:initial;--tw-saturate:initial;--tw-sepia:initial;--tw-drop-shadow:initial;--tw-drop-shadow-color:initial;--tw-drop-shadow-alpha:100%;--tw-drop-shadow-size:initial;--tw-duration:initial;--tw-ease:initial;--tw-content:""}}}@layer theme{:root,:host{--font-sans:"Instrument Sans", ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";--font-serif:ui-serif, Georgia, Cambria, "Times New Roman", Times, serif;--font-mono:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;--color-red-50:oklch(97.1% .013 17.38);--color-red-100:oklch(93.6% .032 17.717);--color-red-200:oklch(88.5% .062 18.334);--color-red-300:oklch(80.8% .114 19.571);--color-red-400:oklch(70.4% .191 22.216);--color-red-500:oklch(63.7% .237 25.331);--color-red-600:oklch(57.7% .245 27.325);--color-red-700:oklch(50.5% .213 27.518);--color-red-800:oklch(44.4% .177 26.899);--color-red-900:oklch(39.6% .141 25.723);--color-red-950:oklch(25.8% .092 26.042);--color-orange-50:oklch(98% .016 73.684);--color-orange-100:oklch(95.4% .038 75.164);--color-orange-200:oklch(90.1% .076 70.697);--color-orange-300:oklch(83.7% .128 66.29);--color-orange-400:oklch(75% .183 55.934);--color-orange-500:oklch(70.5% .213 47.604);--color-orange-600:oklch(64.6% .222 41.116);--color-orange-700:oklch(55.3% .195 38.402);--color-orange-800:oklch(47% .157 37.304);--color-orange-900:oklch(40.8% .123 38.172);--color-orange-950:oklch(26.6% .079 36.259);--color-amber-50:oklch(98.7% .022 95.277);--color-amber-100:oklch(96.2% .059 95.617);--color-amber-200:oklch(92.4% .12 95.746);--color-amber-300:oklch(87.9% .169 91.605);--color-amber-400:oklch(82.8% .189 84.429);--color-amber-500:oklch(76.9% .188 70.08);--color-amber-600:oklch(66.6% .179 58.318);--color-amber-700:oklch(55.5% .163 48.998);--color-amber-800:oklch(47.3% .137 46.201);--color-amber-900:oklch(41.4% .112 45.904);--color-amber-950:oklch(27.9% .077 45.635);--color-yellow-50:oklch(98.7% .026 102.212);--color-yellow-100:oklch(97.3% .071 103.193);--color-yellow-200:oklch(94.5% .129 101.54);--color-yellow-300:oklch(90.5% .182 98.111);--color-yellow-400:oklch(85.2% .199 91.936);--color-yellow-500:oklch(79.5% .184 86.047);--color-yellow-600:oklch(68.1% .162 75.834);--color-yellow-700:oklch(55.4% .135 66.442);--color-yellow-800:oklch(47.6% .114 61.907);--color-yellow-900:oklch(42.1% .095 57.708);--color-yellow-950:oklch(28.6% .066 53.813);--color-lime-50:oklch(98.6% .031 120.757);--color-lime-100:oklch(96.7% .067 122.328);--color-lime-200:oklch(93.8% .127 124.321);--color-lime-300:oklch(89.7% .196 126.665);--color-lime-400:oklch(84.1% .238 128.85);--color-lime-500:oklch(76.8% .233 130.85);--color-lime-600:oklch(64.8% .2 131.684);--color-lime-700:oklch(53.2% .157 131.589);--color-lime-800:oklch(45.3% .124 130.933);--color-lime-900:oklch(40.5% .101 131.063);--color-lime-950:oklch(27.4% .072 132.109);--color-green-50:oklch(98.2% .018 155.826);--color-green-100:oklch(96.2% .044 156.743);--color-green-200:oklch(92.5% .084 155.995);--color-green-300:oklch(87.1% .15 154.449);--color-green-400:oklch(79.2% .209 151.711);--color-green-500:oklch(72.3% .219 149.579);--color-green-600:oklch(62.7% .194 149.214);--color-green-700:oklch(52.7% .154 150.069);--color-green-800:oklch(44.8% .119 151.328);--color-green-900:oklch(39.3% .095 152.535);--color-green-950:oklch(26.6% .065 152.934);--color-emerald-50:oklch(97.9% .021 166.113);--color-emerald-100:oklch(95% .052 163.051);--color-emerald-200:oklch(90.5% .093 164.15);--color-emerald-300:oklch(84.5% .143 164.978);--color-emerald-400:oklch(76.5% .177 163.223);--color-emerald-500:oklch(69.6% .17 162.48);--color-emerald-600:oklch(59.6% .145 163.225);--color-emerald-700:oklch(50.8% .118 165.612);--color-emerald-800:oklch(43.2% .095 166.913);--color-emerald-900:oklch(37.8% .077 168.94);--color-emerald-950:oklch(26.2% .051 172.552);--color-teal-50:oklch(98.4% .014 180.72);--color-teal-100:oklch(95.3% .051 180.801);--color-teal-200:oklch(91% .096 180.426);--color-teal-300:oklch(85.5% .138 181.071);--color-teal-400:oklch(77.7% .152 181.912);--color-teal-500:oklch(70.4% .14 182.503);--color-teal-600:oklch(60% .118 184.704);--color-teal-700:oklch(51.1% .096 186.391);--color-teal-800:oklch(43.7% .078 188.216);--color-teal-900:oklch(38.6% .063 188.416);--color-teal-950:oklch(27.7% .046 192.524);--color-cyan-50:oklch(98.4% .019 200.873);--color-cyan-100:oklch(95.6% .045 203.388);--color-cyan-200:oklch(91.7% .08 205.041);--color-cyan-300:oklch(86.5% .127 207.078);--color-cyan-400:oklch(78.9% .154 211.53);--color-cyan-500:oklch(71.5% .143 215.221);--color-cyan-600:oklch(60.9% .126 221.723);--color-cyan-700:oklch(52% .105 223.128);--color-cyan-800:oklch(45% .085 224.283);--color-cyan-900:oklch(39.8% .07 227.392);--color-cyan-950:oklch(30.2% .056 229.695);--color-sky-50:oklch(97.7% .013 236.62);--color-sky-100:oklch(95.1% .026 236.824);--color-sky-200:oklch(90.1% .058 230.902);--color-sky-300:oklch(82.8% .111 230.318);--color-sky-400:oklch(74.6% .16 232.661);--color-sky-500:oklch(68.5% .169 237.323);--color-sky-600:oklch(58.8% .158 241.966);--color-sky-700:oklch(50% .134 242.749);--color-sky-800:oklch(44.3% .11 240.79);--color-sky-900:oklch(39.1% .09 240.876);--color-sky-950:oklch(29.3% .066 243.157);--color-blue-50:oklch(97% .014 254.604);--color-blue-100:oklch(93.2% .032 255.585);--color-blue-200:oklch(88.2% .059 254.128);--color-blue-300:oklch(80.9% .105 251.813);--color-blue-400:oklch(70.7% .165 254.624);--color-blue-500:oklch(62.3% .214 259.815);--color-blue-600:oklch(54.6% .245 262.881);--color-blue-700:oklch(48.8% .243 264.376);--color-blue-800:oklch(42.4% .199 265.638);--color-blue-900:oklch(37.9% .146 265.522);--color-blue-950:oklch(28.2% .091 267.935);--color-indigo-50:oklch(96.2% .018 272.314);--color-indigo-100:oklch(93% .034 272.788);--color-indigo-200:oklch(87% .065 274.039);--color-indigo-300:oklch(78.5% .115 274.713);--color-indigo-400:oklch(67.3% .182 276.935);--color-indigo-500:oklch(58.5% .233 277.117);--color-indigo-600:oklch(51.1% .262 276.966);--color-indigo-700:oklch(45.7% .24 277.023);--color-indigo-800:oklch(39.8% .195 277.366);--color-indigo-900:oklch(35.9% .144 278.697);--color-indigo-950:oklch(25.7% .09 281.288);--color-violet-50:oklch(96.9% .016 293.756);--color-violet-100:oklch(94.3% .029 294.588);--color-violet-200:oklch(89.4% .057 293.283);--color-violet-300:oklch(81.1% .111 293.571);--color-violet-400:oklch(70.2% .183 293.541);--color-violet-500:oklch(60.6% .25 292.717);--color-violet-600:oklch(54.1% .281 293.009);--color-violet-700:oklch(49.1% .27 292.581);--color-violet-800:oklch(43.2% .232 292.759);--color-violet-900:oklch(38% .189 293.745);--color-violet-950:oklch(28.3% .141 291.089);--color-purple-50:oklch(97.7% .014 308.299);--color-purple-100:oklch(94.6% .033 307.174);--color-purple-200:oklch(90.2% .063 306.703);--color-purple-300:oklch(82.7% .119 306.383);--color-purple-400:oklch(71.4% .203 305.504);--color-purple-500:oklch(62.7% .265 303.9);--color-purple-600:oklch(55.8% .288 302.321);--color-purple-700:oklch(49.6% .265 301.924);--color-purple-800:oklch(43.8% .218 303.724);--color-purple-900:oklch(38.1% .176 304.987);--color-purple-950:oklch(29.1% .149 302.717);--color-fuchsia-50:oklch(97.7% .017 320.058);--color-fuchsia-100:oklch(95.2% .037 318.852);--color-fuchsia-200:oklch(90.3% .076 319.62);--color-fuchsia-300:oklch(83.3% .145 321.434);--color-fuchsia-400:oklch(74% .238 322.16);--color-fuchsia-500:oklch(66.7% .295 322.15);--color-fuchsia-600:oklch(59.1% .293 322.896);--color-fuchsia-700:oklch(51.8% .253 323.949);--color-fuchsia-800:oklch(45.2% .211 324.591);--color-fuchsia-900:oklch(40.1% .17 325.612);--color-fuchsia-950:oklch(29.3% .136 325.661);--color-pink-50:oklch(97.1% .014 343.198);--color-pink-100:oklch(94.8% .028 342.258);--color-pink-200:oklch(89.9% .061 343.231);--color-pink-300:oklch(82.3% .12 346.018);--color-pink-400:oklch(71.8% .202 349.761);--color-pink-500:oklch(65.6% .241 354.308);--color-pink-600:oklch(59.2% .249 .584);--color-pink-700:oklch(52.5% .223 3.958);--color-pink-800:oklch(45.9% .187 3.815);--color-pink-900:oklch(40.8% .153 2.432);--color-pink-950:oklch(28.4% .109 3.907);--color-rose-50:oklch(96.9% .015 12.422);--color-rose-100:oklch(94.1% .03 12.58);--color-rose-200:oklch(89.2% .058 10.001);--color-rose-300:oklch(81% .117 11.638);--color-rose-400:oklch(71.2% .194 13.428);--color-rose-500:oklch(64.5% .246 16.439);--color-rose-600:oklch(58.6% .253 17.585);--color-rose-700:oklch(51.4% .222 16.935);--color-rose-800:oklch(45.5% .188 13.697);--color-rose-900:oklch(41% .159 10.272);--color-rose-950:oklch(27.1% .105 12.094);--color-slate-50:oklch(98.4% .003 247.858);--color-slate-100:oklch(96.8% .007 247.896);--color-slate-200:oklch(92.9% .013 255.508);--color-slate-300:oklch(86.9% .022 252.894);--color-slate-400:oklch(70.4% .04 256.788);--color-slate-500:oklch(55.4% .046 257.417);--color-slate-600:oklch(44.6% .043 257.281);--color-slate-700:oklch(37.2% .044 257.287);--color-slate-800:oklch(27.9% .041 260.031);--color-slate-900:oklch(20.8% .042 265.755);--color-slate-950:oklch(12.9% .042 264.695);--color-gray-50:oklch(98.5% .002 247.839);--color-gray-100:oklch(96.7% .003 264.542);--color-gray-200:oklch(92.8% .006 264.531);--color-gray-300:oklch(87.2% .01 258.338);--color-gray-400:oklch(70.7% .022 261.325);--color-gray-500:oklch(55.1% .027 264.364);--color-gray-600:oklch(44.6% .03 256.802);--color-gray-700:oklch(37.3% .034 259.733);--color-gray-800:oklch(27.8% .033 256.848);--color-gray-900:oklch(21% .034 264.665);--color-gray-950:oklch(13% .028 261.692);--color-zinc-50:oklch(98.5% 0 0);--color-zinc-100:oklch(96.7% .001 286.375);--color-zinc-200:oklch(92% .004 286.32);--color-zinc-300:oklch(87.1% .006 286.286);--color-zinc-400:oklch(70.5% .015 286.067);--color-zinc-500:oklch(55.2% .016 285.938);--color-zinc-600:oklch(44.2% .017 285.786);--color-zinc-700:oklch(37% .013 285.805);--color-zinc-800:oklch(27.4% .006 286.033);--color-zinc-900:oklch(21% .006 285.885);--color-zinc-950:oklch(14.1% .005 285.823);--color-neutral-50:oklch(98.5% 0 0);--color-neutral-100:oklch(97% 0 0);--color-neutral-200:oklch(92.2% 0 0);--color-neutral-300:oklch(87% 0 0);--color-neutral-400:oklch(70.8% 0 0);--color-neutral-500:oklch(55.6% 0 0);--color-neutral-600:oklch(43.9% 0 0);--color-neutral-700:oklch(37.1% 0 0);--color-neutral-800:oklch(26.9% 0 0);--color-neutral-900:oklch(20.5% 0 0);--color-neutral-950:oklch(14.5% 0 0);--color-stone-50:oklch(98.5% .001 106.423);--color-stone-100:oklch(97% .001 106.424);--color-stone-200:oklch(92.3% .003 48.717);--color-stone-300:oklch(86.9% .005 56.366);--color-stone-400:oklch(70.9% .01 56.259);--color-stone-500:oklch(55.3% .013 58.071);--color-stone-600:oklch(44.4% .011 73.639);--color-stone-700:oklch(37.4% .01 67.558);--color-stone-800:oklch(26.8% .007 34.298);--color-stone-900:oklch(21.6% .006 56.043);--color-stone-950:oklch(14.7% .004 49.25);--color-black:#000;--color-white:#fff;--spacing:.25rem;--breakpoint-sm:40rem;--breakpoint-md:48rem;--breakpoint-lg:64rem;--breakpoint-xl:80rem;--breakpoint-2xl:96rem;--container-3xs:16rem;--container-2xs:18rem;--container-xs:20rem;--container-sm:24rem;--container-md:28rem;--container-lg:32rem;--container-xl:36rem;--container-2xl:42rem;--container-3xl:48rem;--container-4xl:56rem;--container-5xl:64rem;--container-6xl:72rem;--container-7xl:80rem;--text-xs:.75rem;--text-xs--line-height:calc(1 / .75);--text-sm:.875rem;--text-sm--line-height:calc(1.25 / .875);--text-base:1rem;--text-base--line-height: 1.5 ;--text-lg:1.125rem;--text-lg--line-height:calc(1.75 / 1.125);--text-xl:1.25rem;--text-xl--line-height:calc(1.75 / 1.25);--text-2xl:1.5rem;--text-2xl--line-height:calc(2 / 1.5);--text-3xl:1.875rem;--text-3xl--line-height: 1.2 ;--text-4xl:2.25rem;--text-4xl--line-height:calc(2.5 / 2.25);--text-5xl:3rem;--text-5xl--line-height:1;--text-6xl:3.75rem;--text-6xl--line-height:1;--text-7xl:4.5rem;--text-7xl--line-height:1;--text-8xl:6rem;--text-8xl--line-height:1;--text-9xl:8rem;--text-9xl--line-height:1;--font-weight-thin:100;--font-weight-extralight:200;--font-weight-light:300;--font-weight-normal:400;--font-weight-medium:500;--font-weight-semibold:600;--font-weight-bold:700;--font-weight-extrabold:800;--font-weight-black:900;--tracking-tighter:-.05em;--tracking-tight:-.025em;--tracking-normal:0em;--tracking-wide:.025em;--tracking-wider:.05em;--tracking-widest:.1em;--leading-tight:1.25;--leading-snug:1.375;--leading-normal:1.5;--leading-relaxed:1.625;--leading-loose:2;--radius-xs:.125rem;--radius-sm:.25rem;--radius-md:.375rem;--radius-lg:.5rem;--radius-xl:.75rem;--radius-2xl:1rem;--radius-3xl:1.5rem;--radius-4xl:2rem;--shadow-2xs:0 1px #0000000d;--shadow-xs:0 1px 2px 0 #0000000d;--shadow-sm:0 1px 3px 0 #0000001a, 0 1px 2px -1px #0000001a;--shadow-md:0 4px 6px -1px #0000001a, 0 2px 4px -2px #0000001a;--shadow-lg:0 10px 15px -3px #0000001a, 0 4px 6px -4px #0000001a;--shadow-xl:0 20px 25px -5px #0000001a, 0 8px 10px -6px #0000001a;--shadow-2xl:0 25px 50px -12px #00000040;--inset-shadow-2xs:inset 0 1px #0000000d;--inset-shadow-xs:inset 0 1px 1px #0000000d;--inset-shadow-sm:inset 0 2px 4px #0000000d;--drop-shadow-xs:0 1px 1px #0000000d;--drop-shadow-sm:0 1px 2px #00000026;--drop-shadow-md:0 3px 3px #0000001f;--drop-shadow-lg:0 4px 4px #00000026;--drop-shadow-xl:0 9px 7px #0000001a;--drop-shadow-2xl:0 25px 25px #00000026;--ease-in:cubic-bezier(.4, 0, 1, 1);--ease-out:cubic-bezier(0, 0, .2, 1);--ease-in-out:cubic-bezier(.4, 0, .2, 1);--animate-spin:spin 1s linear infinite;--animate-ping:ping 1s cubic-bezier(0, 0, .2, 1) infinite;--animate-pulse:pulse 2s cubic-bezier(.4, 0, .6, 1) infinite;--animate-bounce:bounce 1s infinite;--blur-xs:4px;--blur-sm:8px;--blur-md:12px;--blur-lg:16px;--blur-xl:24px;--blur-2xl:40px;--blur-3xl:64px;--perspective-dramatic:100px;--perspective-near:300px;--perspective-normal:500px;--perspective-midrange:800px;--perspective-distant:1200px;--aspect-video:16 / 9;--default-transition-duration:.15s;--default-transition-timing-function:cubic-bezier(.4, 0, .2, 1);--default-font-family:var(--font-sans);--default-mono-font-family:var(--font-mono)}}@layer base{*,:after,:before,::backdrop{box-sizing:border-box;border:0 solid;margin:0;padding:0}::file-selector-button{box-sizing:border-box;border:0 solid;margin:0;padding:0}html,:host{-webkit-text-size-adjust:100%;tab-size:4;line-height:1.5;font-family:var(--default-font-family,ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji");font-feature-settings:var(--default-font-feature-settings,normal);font-variation-settings:var(--default-font-variation-settings,normal);-webkit-tap-highlight-color:transparent}hr{height:0;color:inherit;border-top-width:1px}abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}h1,h2,h3,h4,h5,h6{font-size:inherit;font-weight:inherit}a{color:inherit;-webkit-text-decoration:inherit;text-decoration:inherit}b,strong{font-weight:bolder}code,kbd,samp,pre{font-family:var(--default-mono-font-family,ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace);font-feature-settings:var(--default-mono-font-feature-settings,normal);font-variation-settings:var(--default-mono-font-variation-settings,normal);font-size:1em}small{font-size:80%}sub,sup{vertical-align:baseline;font-size:75%;line-height:0;position:relative}sub{bottom:-.25em}sup{top:-.5em}table{text-indent:0;border-color:inherit;border-collapse:collapse}:-moz-focusring{outline:auto}progress{vertical-align:baseline}summary{display:list-item}ol,ul,menu{list-style:none}img,svg,video,canvas,audio,iframe,embed,object{vertical-align:middle;display:block}img,video{max-width:100%;height:auto}button,input,select,optgroup,textarea{font:inherit;font-feature-settings:inherit;font-variation-settings:inherit;letter-spacing:inherit;color:inherit;opacity:1;background-color:#0000;border-radius:0}::file-selector-button{font:inherit;font-feature-settings:inherit;font-variation-settings:inherit;letter-spacing:inherit;color:inherit;opacity:1;background-color:#0000;border-radius:0}:where(select:is([multiple],[size])) optgroup{font-weight:bolder}:where(select:is([multiple],[size])) optgroup option{padding-inline-start:20px}::file-selector-button{margin-inline-end:4px}::placeholder{opacity:1}@supports (not ((-webkit-appearance:-apple-pay-button))) or (contain-intrinsic-size:1px){::placeholder{color:currentColor}@supports (color:color-mix(in lab,red,red)){::placeholder{color:color-mix(in oklab,currentcolor 50%,transparent)}}}textarea{resize:vertical}::-webkit-search-decoration{-webkit-appearance:none}::-webkit-date-and-time-value{min-height:1lh;text-align:inherit}::-webkit-datetime-edit{display:inline-flex}::-webkit-datetime-edit-fields-wrapper{padding:0}::-webkit-datetime-edit{padding-block:0}::-webkit-datetime-edit-year-field{padding-block:0}::-webkit-datetime-edit-month-field{padding-block:0}::-webkit-datetime-edit-day-field{padding-block:0}::-webkit-datetime-edit-hour-field{padding-block:0}::-webkit-datetime-edit-minute-field{padding-block:0}::-webkit-datetime-edit-second-field{padding-block:0}::-webkit-datetime-edit-millisecond-field{padding-block:0}::-webkit-datetime-edit-meridiem-field{padding-block:0}::-webkit-calendar-picker-indicator{line-height:1}:-moz-ui-invalid{box-shadow:none}button,input:where([type=button],[type=reset],[type=submit]){appearance:button}::file-selector-button{appearance:button}::-webkit-inner-spin-button{height:auto}::-webkit-outer-spin-button{height:auto}[hidden]:where(:not([hidden=until-found])){display:none!important}}@layer components;@layer utilities{.absolute{position:absolute}.fixed{position:fixed}.relative{position:relative}.static{position:static}.inset-0{inset:calc(var(--spacing) * 0)}.start{inset-inline-start:var(--spacing)}.top-0{top:calc(var(--spacing) * 0)}.right-0{right:calc(var(--spacing) * 0)}.container{width:100%}@media(min-width:40rem){.container{max-width:40rem}}@media(min-width:48rem){.container{max-width:48rem}}@media(min-width:64rem){.container{max-width:64rem}}@media(min-width:80rem){.container{max-width:80rem}}@media(min-width:96rem){.container{max-width:96rem}}.mx-auto{margin-inline:auto}.-mt-\[6\.6rem\]{margin-top:-6.6rem}.-mt-px{margin-top:-1px}.mt-2{margin-top:calc(var(--spacing) * 2)}.mt-4{margin-top:calc(var(--spacing) * 4)}.mt-6{margin-top:calc(var(--spacing) * 6)}.mt-8{margin-top:calc(var(--spacing) * 8)}.mr-2{margin-right:calc(var(--spacing) * 2)}.-mb-px{margin-bottom:-1px}.mb-1{margin-bottom:calc(var(--spacing) * 1)}.mb-2{margin-bottom:calc(var(--spacing) * 2)}.mb-4{margin-bottom:calc(var(--spacing) * 4)}.mb-6{margin-bottom:calc(var(--spacing) * 6)}.-ml-8{margin-left:calc(var(--spacing) * -8)}.-ml-px{margin-left:-1px}.ml-1{margin-left:calc(var(--spacing) * 1)}.ml-2{margin-left:calc(var(--spacing) * 2)}.ml-4{margin-left:calc(var(--spacing) * 4)}.ml-12{margin-left:calc(var(--spacing) * 12)}.contents{display:contents}.flex{display:flex}.grid{display:grid}.hidden{display:none}.inline-block{display:inline-block}.inline-flex{display:inline-flex}.table{display:table}.aspect-\[335\/364\]{aspect-ratio:335/364}.h-1{height:calc(var(--spacing) * 1)}.h-1\.5{height:calc(var(--spacing) * 1.5)}.h-2{height:calc(var(--spacing) * 2)}.h-2\.5{height:calc(var(--spacing) * 2.5)}.h-3{height:calc(var(--spacing) * 3)}.h-3\.5{height:calc(var(--spacing) * 3.5)}.h-5{height:calc(var(--spacing) * 5)}.h-8{height:calc(var(--spacing) * 8)}.h-14{height:calc(var(--spacing) * 14)}.h-14\.5{height:calc(var(--spacing) * 14.5)}.h-16{height:calc(var(--spacing) * 16)}.min-h-screen{min-height:100vh}.w-1{width:calc(var(--spacing) * 1)}.w-1\.5{width:calc(var(--spacing) * 1.5)}.w-2{width:calc(var(--spacing) * 2)}.w-2\.5{width:calc(var(--spacing) * 2.5)}.w-3{width:calc(var(--spacing) * 3)}.w-3\.5{width:calc(var(--spacing) * 3.5)}.w-5{width:calc(var(--spacing) * 5)}.w-8{width:calc(var(--spacing) * 8)}.w-\[438px\]{width:438px}.w-auto{width:auto}.w-full{width:100%}.max-w-6xl{max-width:var(--container-6xl)}.max-w-\[335px\]{max-width:335px}.max-w-none{max-width:none}.max-w-xl{max-width:var(--container-xl)}.flex-1{flex:1}.shrink-0{flex-shrink:0}.translate-y-0{--tw-translate-y:calc(var(--spacing) * 0);translate:var(--tw-translate-x) var(--tw-translate-y)}.transform{transform:var(--tw-rotate-x,) var(--tw-rotate-y,) var(--tw-rotate-z,) var(--tw-skew-x,) var(--tw-skew-y,)}.cursor-default{cursor:default}.cursor-not-allowed{cursor:not-allowed}.grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}.flex-col{flex-direction:column}.flex-col-reverse{flex-direction:column-reverse}.items-center{align-items:center}.justify-between{justify-content:space-between}.justify-center{justify-content:center}.justify-end{justify-content:flex-end}.justify-items-center{justify-items:center}.gap-2{gap:calc(var(--spacing) * 2)}.gap-3{gap:calc(var(--spacing) * 3)}.gap-4{gap:calc(var(--spacing) * 4)}:where(.space-x-1>:not(:last-child)){--tw-space-x-reverse:0;margin-inline-start:calc(calc(var(--spacing) * 1) * var(--tw-space-x-reverse));margin-inline-end:calc(calc(var(--spacing) * 1) * calc(1 - var(--tw-space-x-reverse)))}.overflow-hidden{overflow:hidden}.rounded-full{border-radius:3.40282e38px}.rounded-md{border-radius:var(--radius-md)}.rounded-sm{border-radius:var(--radius-sm)}.rounded-t-lg{border-top-left-radius:var(--radius-lg);border-top-right-radius:var(--radius-lg)}.rounded-l-md{border-top-left-radius:var(--radius-md);border-bottom-left-radius:var(--radius-md)}.rounded-r-md{border-top-right-radius:var(--radius-md);border-bottom-right-radius:var(--radius-md)}.rounded-br-lg{border-bottom-right-radius:var(--radius-lg)}.rounded-bl-lg{border-bottom-left-radius:var(--radius-lg)}.border{border-style:var(--tw-border-style);border-width:1px}.border-t{border-top-style:var(--tw-border-style);border-top-width:1px}.border-r{border-right-style:var(--tw-border-style);border-right-width:1px}.border-\[\#19140035\]{border-color:#19140035}.border-\[\#e3e3e0\]{border-color:#e3e3e0}.border-black{border-color:var(--color-black)}.border-gray-200{border-color:var(--color-gray-200)}.border-gray-300{border-color:var(--color-gray-300)}.border-gray-400{border-color:var(--color-gray-400)}.border-transparent{border-color:#0000}.bg-\[\#1b1b18\]{background-color:#1b1b18}.bg-\[\#FDFDFC\]{background-color:#fdfdfc}.bg-\[\#dbdbd7\]{background-color:#dbdbd7}.bg-\[\#fff2f2\]{background-color:#fff2f2}.bg-gray-100{background-color:var(--color-gray-100)}.bg-gray-200{background-color:var(--color-gray-200)}.bg-white{background-color:var(--color-white)}.p-6{padding:calc(var(--spacing) * 6)}.px-2{padding-inline:calc(var(--spacing) * 2)}.px-4{padding-inline:calc(var(--spacing) * 4)}.px-5{padding-inline:calc(var(--spacing) * 5)}.px-6{padding-inline:calc(var(--spacing) * 6)}.py-1{padding-block:calc(var(--spacing) * 1)}.py-1\.5{padding-block:calc(var(--spacing) * 1.5)}.py-2{padding-block:calc(var(--spacing) * 2)}.py-4{padding-block:calc(var(--spacing) * 4)}.pt-8{padding-top:calc(var(--spacing) * 8)}.pb-6{padding-bottom:calc(var(--spacing) * 6)}.pb-12{padding-bottom:calc(var(--spacing) * 12)}.text-center{text-align:center}.text-lg{font-size:var(--text-lg);line-height:var(--tw-leading,var(--text-lg--line-height))}.text-sm{font-size:var(--text-sm);line-height:var(--tw-leading,var(--text-sm--line-height))}.text-\[13px\]{font-size:13px}.leading-5{--tw-leading:calc(var(--spacing) * 5);line-height:calc(var(--spacing) * 5)}.leading-7{--tw-leading:calc(var(--spacing) * 7);line-height:calc(var(--spacing) * 7)}.leading-\[20px\]{--tw-leading:20px;line-height:20px}.leading-normal{--tw-leading:var(--leading-normal);line-height:var(--leading-normal)}.font-medium{--tw-font-weight:var(--font-weight-medium);font-weight:var(--font-weight-medium)}.font-semibold{--tw-font-weight:var(--font-weight-semibold);font-weight:var(--font-weight-semibold)}.tracking-wider{--tw-tracking:var(--tracking-wider);letter-spacing:var(--tracking-wider)}.text-\[\#1B1B18\],.text-\[\#1b1b18\]{color:#1b1b18}.text-\[\#706f6c\]{color:#706f6c}.text-\[\#F3BEC7\]{color:#f3bec7}.text-\[\#F8B803\]{color:#f8b803}.text-\[\#F53003\],.text-\[\#f53003\]{color:#f53003}.text-gray-200{color:var(--color-gray-200)}.text-gray-300{color:var(--color-gray-300)}.text-gray-400{color:var(--color-gray-400)}.text-gray-500{color:var(--color-gray-500)}.text-gray-600{color:var(--color-gray-600)}.text-gray-700{color:var(--color-gray-700)}.text-gray-800{color:var(--color-gray-800)}.text-gray-900{color:var(--color-gray-900)}.text-white{color:var(--color-white)}.uppercase{text-transform:uppercase}.underline{text-decoration-line:underline}.underline-offset-4{text-underline-offset:4px}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.opacity-100{opacity:1}.mix-blend-color{mix-blend-mode:color}.mix-blend-darken{mix-blend-mode:darken}.mix-blend-hard-light{mix-blend-mode:hard-light}.mix-blend-multiply{mix-blend-mode:multiply}.shadow{--tw-shadow:0 1px 3px 0 var(--tw-shadow-color,#0000001a), 0 1px 2px -1px var(--tw-shadow-color,#0000001a);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.shadow-\[0px_0px_1px_0px_rgba\(0\,0\,0\,0\.03\)\,0px_1px_2px_0px_rgba\(0\,0\,0\,0\.06\)\]{--tw-shadow:0px 0px 1px 0px var(--tw-shadow-color,#00000008), 0px 1px 2px 0px var(--tw-shadow-color,#0000000f);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.shadow-\[inset_0px_0px_0px_1px_rgba\(26\,26\,0\,0\.16\)\]{--tw-shadow:inset 0px 0px 0px 1px var(--tw-shadow-color,#1a1a0029);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.shadow-sm{--tw-shadow:0 1px 3px 0 var(--tw-shadow-color,#0000001a), 0 1px 2px -1px var(--tw-shadow-color,#0000001a);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.ring-gray-300{--tw-ring-color:var(--color-gray-300)}.filter{filter:var(--tw-blur,) var(--tw-brightness,) var(--tw-contrast,) var(--tw-grayscale,) var(--tw-hue-rotate,) var(--tw-invert,) var(--tw-saturate,) var(--tw-sepia,) var(--tw-drop-shadow,)}.transition{transition-property:color,background-color,border-color,outline-color,text-decoration-color,fill,stroke,--tw-gradient-from,--tw-gradient-via,--tw-gradient-to,opacity,box-shadow,transform,translate,scale,rotate,filter,-webkit-backdrop-filter,backdrop-filter,display,content-visibility,overlay,pointer-events;transition-timing-function:var(--tw-ease,var(--default-transition-timing-function));transition-duration:var(--tw-duration,var(--default-transition-duration))}.transition-all{transition-property:all;transition-timing-function:var(--tw-ease,var(--default-transition-timing-function));transition-duration:var(--tw-duration,var(--default-transition-duration))}.transition-opacity{transition-property:opacity;transition-timing-function:var(--tw-ease,var(--default-transition-timing-function));transition-duration:var(--tw-duration,var(--default-transition-duration))}.delay-200{transition-delay:.2s}.delay-300{transition-delay:.3s}.delay-400{transition-delay:.4s}.duration-150{--tw-duration:.15s;transition-duration:.15s}.duration-750{--tw-duration:.75s;transition-duration:.75s}.ease-in-out{--tw-ease:var(--ease-in-out);transition-timing-function:var(--ease-in-out)}.\[--stroke-color\:\#1B1B18\]{--stroke-color:#1b1b18}.not-has-\[nav\]\:hidden:not(:has(:is(nav))){display:none}.before\:absolute:before{content:var(--tw-content);position:absolute}.before\:top-0:before{content:var(--tw-content);top:calc(var(--spacing) * 0)}.before\:top-1\/2:before{content:var(--tw-content);top:50%}.before\:bottom-0:before{content:var(--tw-content);bottom:calc(var(--spacing) * 0)}.before\:bottom-1\/2:before{content:var(--tw-content);bottom:50%}.before\:left-\[0\.4rem\]:before{content:var(--tw-content);left:.4rem}.before\:border-l:before{content:var(--tw-content);border-left-style:var(--tw-border-style);border-left-width:1px}.before\:border-\[\#e3e3e0\]:before{content:var(--tw-content);border-color:#e3e3e0}@media(hover:hover){.hover\:border-\[\#1915014a\]:hover{border-color:#1915014a}.hover\:border-\[\#19140035\]:hover{border-color:#19140035}.hover\:border-black:hover{border-color:var(--color-black)}.hover\:bg-black:hover{background-color:var(--color-black)}.hover\:bg-gray-100:hover{background-color:var(--color-gray-100)}.hover\:text-gray-400:hover{color:var(--color-gray-400)}.hover\:text-gray-700:hover{color:var(--color-gray-700)}}.focus\:border-blue-300:focus{border-color:var(--color-blue-300)}.focus\:ring:focus{--tw-ring-shadow:var(--tw-ring-inset,) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color,currentcolor);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.focus\:outline-none:focus{--tw-outline-style:none;outline-style:none}.active\:bg-gray-100:active{background-color:var(--color-gray-100)}.active\:text-gray-500:active{color:var(--color-gray-500)}.active\:text-gray-700:active{color:var(--color-gray-700)}.active\:text-gray-800:active{color:var(--color-gray-800)}@media(min-width:40rem){.sm\:flex{display:flex}.sm\:hidden{display:none}.sm\:flex-1{flex:1}.sm\:items-center{align-items:center}.sm\:justify-between{justify-content:space-between}.sm\:justify-start{justify-content:flex-start}.sm\:gap-2{gap:calc(var(--spacing) * 2)}.sm\:px-6{padding-inline:calc(var(--spacing) * 6)}.sm\:pt-0{padding-top:calc(var(--spacing) * 0)}}@media(min-width:64rem){.lg\:mt-10{margin-top:calc(var(--spacing) * 10)}.lg\:mb-0{margin-bottom:calc(var(--spacing) * 0)}.lg\:mb-6{margin-bottom:calc(var(--spacing) * 6)}.lg\:-ml-px{margin-left:-1px}.lg\:ml-0{margin-left:calc(var(--spacing) * 0)}.lg\:block{display:block}.lg\:aspect-auto{aspect-ratio:auto}.lg\:w-\[438px\]{width:438px}.lg\:max-w-4xl{max-width:var(--container-4xl)}.lg\:grow{flex-grow:1}.lg\:flex-row{flex-direction:row}.lg\:justify-center{justify-content:center}.lg\:rounded-t-none{border-top-left-radius:0;border-top-right-radius:0}.lg\:rounded-tl-lg{border-top-left-radius:var(--radius-lg)}.lg\:rounded-r-lg{border-top-right-radius:var(--radius-lg);border-bottom-right-radius:var(--radius-lg)}.lg\:rounded-br-none{border-bottom-right-radius:0}.lg\:p-8{padding:calc(var(--spacing) * 8)}.lg\:p-20{padding:calc(var(--spacing) * 20)}.lg\:px-8{padding-inline:calc(var(--spacing) * 8)}.lg\:pb-10{padding-bottom:calc(var(--spacing) * 10)}}.rtl\:flex-row-reverse:where(:dir(rtl),[dir=rtl],[dir=rtl] *){flex-direction:row-reverse}@media(prefers-color-scheme:dark){.dark\:border-\[\#3E3E3A\]{border-color:#3e3e3a}.dark\:border-\[\#eeeeec\]{border-color:#eeeeec}.dark\:border-gray-600{border-color:var(--color-gray-600)}.dark\:bg-\[\#0a0a0a\]{background-color:#0a0a0a}.dark\:bg-\[\#1D0002\]{background-color:#1d0002}.dark\:bg-\[\#3E3E3A\]{background-color:#3e3e3a}.dark\:bg-\[\#161615\]{background-color:#161615}.dark\:bg-\[\#eeeeec\]{background-color:#eeeeec}.dark\:bg-gray-700{background-color:var(--color-gray-700)}.dark\:bg-gray-800{background-color:var(--color-gray-800)}.dark\:bg-gray-900{background-color:var(--color-gray-900)}.dark\:text-\[\#1C1C1A\]{color:#1c1c1a}.dark\:text-\[\#4B0600\]{color:#4b0600}.dark\:text-\[\#391800\]{color:#391800}.dark\:text-\[\#733000\]{color:#733000}.dark\:text-\[\#A1A09A\]{color:#a1a09a}.dark\:text-\[\#EDEDEC\]{color:#ededec}.dark\:text-\[\#F61500\]{color:#f61500}.dark\:text-\[\#FF4433\]{color:#f43}.dark\:text-black{color:var(--color-black)}.dark\:text-gray-200{color:var(--color-gray-200)}.dark\:text-gray-300{color:var(--color-gray-300)}.dark\:text-gray-400{color:var(--color-gray-400)}.dark\:text-gray-600{color:var(--color-gray-600)}.dark\:mix-blend-hard-light{mix-blend-mode:hard-light}.dark\:mix-blend-normal{mix-blend-mode:normal}.dark\:shadow-\[inset_0px_0px_0px_1px_\#fffaed2d\]{--tw-shadow:inset 0px 0px 0px 1px var(--tw-shadow-color,#fffaed2d);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.dark\:\[--stroke-color\:\#FF750F\]{--stroke-color:#ff750f}.dark\:before\:border-\[\#3E3E3A\]:before{content:var(--tw-content);border-color:#3e3e3a}@media(hover:hover){.dark\:hover\:border-\[\#3E3E3A\]:hover{border-color:#3e3e3a}.dark\:hover\:border-\[\#62605b\]:hover{border-color:#62605b}.dark\:hover\:border-white:hover{border-color:var(--color-white)}.dark\:hover\:bg-gray-900:hover{background-color:var(--color-gray-900)}.dark\:hover\:bg-white:hover{background-color:var(--color-white)}.dark\:hover\:text-gray-200:hover{color:var(--color-gray-200)}.dark\:hover\:text-gray-300:hover{color:var(--color-gray-300)}}.dark\:focus\:border-blue-700:focus{border-color:var(--color-blue-700)}.dark\:focus\:border-blue-800:focus{border-color:var(--color-blue-800)}.dark\:active\:bg-gray-700:active{background-color:var(--color-gray-700)}.dark\:active\:text-gray-300:active{color:var(--color-gray-300)}}@starting-style{.starting\:opacity-0{opacity:0}}@media(prefers-reduced-motion:no-preference){@starting-style{.motion-safe\:starting\:-translate-x-\[26px\]{--tw-translate-x: -26px ;translate:var(--tw-translate-x) var(--tw-translate-y)}}@starting-style{.motion-safe\:starting\:-translate-x-\[51px\]{--tw-translate-x: -51px ;translate:var(--tw-translate-x) var(--tw-translate-y)}}@starting-style{.motion-safe\:starting\:-translate-x-\[78px\]{--tw-translate-x: -78px ;translate:var(--tw-translate-x) var(--tw-translate-y)}}@starting-style{.motion-safe\:starting\:-translate-x-\[102px\]{--tw-translate-x: -102px ;translate:var(--tw-translate-x) var(--tw-translate-y)}}@starting-style{.motion-safe\:starting\:translate-y-6{--tw-translate-y:calc(var(--spacing) * 6);translate:var(--tw-translate-x) var(--tw-translate-y)}}}}@property --tw-translate-x{syntax:"*";inherits:false;initial-value:0}@property --tw-translate-y{syntax:"*";inherits:false;initial-value:0}@property --tw-translate-z{syntax:"*";inherits:false;initial-value:0}@property --tw-rotate-x{syntax:"*";inherits:false}@property --tw-rotate-y{syntax:"*";inherits:false}@property --tw-rotate-z{syntax:"*";inherits:false}@property --tw-skew-x{syntax:"*";inherits:false}@property --tw-skew-y{syntax:"*";inherits:false}@property --tw-space-x-reverse{syntax:"*";inherits:false;initial-value:0}@property --tw-border-style{syntax:"*";inherits:false;initial-value:solid}@property --tw-leading{syntax:"*";inherits:false}@property --tw-font-weight{syntax:"*";inherits:false}@property --tw-tracking{syntax:"*";inherits:false}@property --tw-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-shadow-color{syntax:"*";inherits:false}@property --tw-shadow-alpha{syntax:"<percentage>";inherits:false;initial-value:100%}@property --tw-inset-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-inset-shadow-color{syntax:"*";inherits:false}@property --tw-inset-shadow-alpha{syntax:"<percentage>";inherits:false;initial-value:100%}@property --tw-ring-color{syntax:"*";inherits:false}@property --tw-ring-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-inset-ring-color{syntax:"*";inherits:false}@property --tw-inset-ring-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-ring-inset{syntax:"*";inherits:false}@property --tw-ring-offset-width{syntax:"<length>";inherits:false;initial-value:0}@property --tw-ring-offset-color{syntax:"*";inherits:false;initial-value:#fff}@property --tw-ring-offset-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-blur{syntax:"*";inherits:false}@property --tw-brightness{syntax:"*";inherits:false}@property --tw-contrast{syntax:"*";inherits:false}@property --tw-grayscale{syntax:"*";inherits:false}@property --tw-hue-rotate{syntax:"*";inherits:false}@property --tw-invert{syntax:"*";inherits:false}@property --tw-opacity{syntax:"*";inherits:false}@property --tw-saturate{syntax:"*";inherits:false}@property --tw-sepia{syntax:"*";inherits:false}@property --tw-drop-shadow{syntax:"*";inherits:false}@property --tw-drop-shadow-color{syntax:"*";inherits:false}@property --tw-drop-shadow-alpha{syntax:"<percentage>";inherits:false;initial-value:100%}@property --tw-drop-shadow-size{syntax:"*";inherits:false}@property --tw-duration{syntax:"*";inherits:false}@property --tw-ease{syntax:"*";inherits:false}@property --tw-content{syntax:"*";inherits:false;initial-value:""}@keyframes spin{to{transform:rotate(360deg)}}@keyframes ping{75%,to{opacity:0;transform:scale(2)}}@keyframes pulse{50%{opacity:.5}}@keyframes bounce{0%,to{animation-timing-function:cubic-bezier(.8,0,1,1);transform:translateY(-25%)}50%{animation-timing-function:cubic-bezier(0,0,.2,1);transform:none}}
        </style>
    @endif
</head>
<body class="bg-[#F1F5F9] min-h-screen flex">
    <aside class="w-72 bg-white border-r border-gray-200 hidden md:flex flex-col justify-between p-6 shrink-0">
        <div>
            <div class="flex items-center space-x-2 mb-10">
                <div class="bg-[#2563EB] text-white p-2.5 rounded-xl flex items-center justify-center font-bold text-sm">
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
                <span class="text-base font-bold tracking-tight text-gray-900">AIRA Conecta</span>
            </div>

            <div class="text-[11px] font-bold text-gray-400 tracking-wider mb-4">MENÚ PRINCIPAL</div>

            <nav class="space-y-1 text-sm font-medium">
                <a href="/" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 transition">
                    <span>
                        <svg width="18" height="20" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_36_271)">
                            <path d="M31.5 28.5V18.4005C31.5 17.5867 31.3344 16.7813 31.0134 16.0335C30.6923 15.2857 30.2225 14.611 29.6325 14.0505L20.067 4.96499C19.5095 4.43532 18.7698 4.13998 18.0007 4.13998C17.2317 4.13998 16.492 4.43532 15.9345 4.96499L6.3675 14.0505C5.77748 14.611 5.30765 15.2857 4.98661 16.0335C4.66556 16.7813 4.5 17.5867 4.5 18.4005V28.5C4.5 29.2956 4.81607 30.0587 5.37868 30.6213C5.94129 31.1839 6.70435 31.5 7.5 31.5H28.5C29.2956 31.5 30.0587 31.1839 30.6213 30.6213C31.1839 30.0587 31.5 29.2956 31.5 28.5Z" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" stroke="black" stroke-opacity="0.6"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_36_271">
                            <rect width="36" height="36" fill="white"/>
                            </clipPath>
                            </defs>
                        </svg>
                    </span> Inicio
                </a>
                <a href="/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 transition">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 24 24">
                        	<path d="M0 0h24v24H0z" fill="none" />
                        	<path fill="currentColor" d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5s-5 2.24-5 5s2.24 5 5 5m0-8c1.65 0 3 1.35 3 3s-1.35 3-3 3s-3-1.35-3-3s1.35-3 3-3M4 22h16c.55 0 1-.45 1-1v-1c0-3.86-3.14-7-7-7h-4c-3.86 0-7 3.14-7 7v1c0 .55.45 1 1 1m6-7h4c2.76 0 5 2.24 5 5H5c0-2.76 2.24-5 5-5" />
                        </svg>
                    </span> Mi perfil
                </a>

                <a href="/curriculum" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 transition">
                    <span>
                        <svg width="18" height="20" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_33_121)">
                            <path d="M10.8002 6.29998H17.1002V11.25C17.1002 13.4887 18.9114 15.3 21.1502 15.3H26.1002V28.8C26.1002 29.295 25.6952 29.7 25.2002 29.7H10.8002C10.3052 29.7 9.9002 29.295 9.9002 28.8V7.19998C9.9002 6.70498 10.3052 6.29998 10.8002 6.29998ZM19.8002 7.41935L24.9808 12.6H21.1502C20.4021 12.6 19.8002 11.9981 19.8002 11.25V7.41935ZM10.8002 3.59998C8.81457 3.59998 7.2002 5.21435 7.2002 7.19998V28.8C7.2002 30.7856 8.81457 32.4 10.8002 32.4H25.2002C27.1858 32.4 28.8002 30.7856 28.8002 28.8V14.0906C28.8002 13.1344 28.4233 12.2175 27.7483 11.5425L20.8521 4.65185C20.1771 3.97685 19.2658 3.59998 18.3096 3.59998H10.8002ZM13.9502 18C13.2021 18 12.6002 18.6019 12.6002 19.35C12.6002 20.0981 13.2021 20.7 13.9502 20.7H22.0502C22.7983 20.7 23.4002 20.0981 23.4002 19.35C23.4002 18.6019 22.7983 18 22.0502 18H13.9502ZM13.9502 23.4C13.2021 23.4 12.6002 24.0019 12.6002 24.75C12.6002 25.4981 13.2021 26.1 13.9502 26.1H22.0502C22.7983 26.1 23.4002 25.4981 23.4002 24.75C23.4002 24.0019 22.7983 23.4 22.0502 23.4H13.9502Z" fill="black" fill-opacity="0.6"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_33_121">
                            <rect width="36" height="36" fill="white"/>
                            </clipPath>
                            </defs>
                        </svg>
                    </span> Mi currículum
                </a>

                <a href="/ofertas" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 transition">
                    <span>
                        <svg width="18" height="20" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_33_118)">
                            <path d="M11.25 9V5.625C11.25 4.72989 11.6056 3.87145 12.2385 3.23851C12.8714 2.60558 13.7299 2.25 14.625 2.25H21.375C22.2701 2.25 23.1286 2.60558 23.7615 3.23851C24.3944 3.87145 24.75 4.72989 24.75 5.625V9H29.25C30.4435 9 31.5881 9.47411 32.432 10.318C33.2759 11.1619 33.75 12.3065 33.75 13.5V29.25C33.75 30.4435 33.2759 31.5881 32.432 32.432C31.5881 33.2759 30.4435 33.75 29.25 33.75H6.75C5.55653 33.75 4.41193 33.2759 3.56802 32.432C2.72411 31.5881 2.25 30.4435 2.25 29.25V13.5C2.25 12.3065 2.72411 11.1619 3.56802 10.318C4.41193 9.47411 5.55653 9 6.75 9H11.25ZM13.5 5.625V9H22.5V5.625C22.5 5.32663 22.3815 5.04048 22.1705 4.8295C21.9595 4.61853 21.6734 4.5 21.375 4.5H14.625C14.3266 4.5 14.0405 4.61853 13.8295 4.8295C13.6185 5.04048 13.5 5.32663 13.5 5.625ZM4.5 21.375V29.25C4.5 29.8467 4.73705 30.419 5.15901 30.841C5.58097 31.2629 6.15326 31.5 6.75 31.5H29.25C29.8467 31.5 30.419 31.2629 30.841 30.841C31.2629 30.419 31.5 29.8467 31.5 29.25V21.375C30.5595 22.0815 29.3918 22.5 28.125 22.5H20.25V23.625C20.25 23.9234 20.1315 24.2095 19.9205 24.4205C19.7095 24.6315 19.4234 24.75 19.125 24.75H16.875C16.5766 24.75 16.2905 24.6315 16.0795 24.4205C15.8685 24.2095 15.75 23.9234 15.75 23.625V22.5H7.875C6.65792 22.5 5.47367 22.1052 4.5 21.375ZM15.75 20.25V19.125C15.75 18.8266 15.8685 18.5405 16.0795 18.3295C16.2905 18.1185 16.5766 18 16.875 18H19.125C19.4234 18 19.7095 18.1185 19.9205 18.3295C20.1315 18.5405 20.25 18.8266 20.25 19.125V20.25H28.125C29.0201 20.25 29.8786 19.8944 30.5115 19.2615C31.1444 18.6286 31.5 17.7701 31.5 16.875V13.5C31.5 12.9033 31.2629 12.331 30.841 11.909C30.419 11.4871 29.8467 11.25 29.25 11.25H6.75C6.15326 11.25 5.58097 11.4871 5.15901 11.909C4.73705 12.331 4.5 12.9033 4.5 13.5V16.875C4.5 17.7701 4.85558 18.6286 5.48851 19.2615C6.12145 19.8944 6.97989 20.25 7.875 20.25H15.75Z" fill="black" fill-opacity="0.6"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_33_118">
                            <rect width="36" height="36" fill="white"/>
                            </clipPath>
                            </defs>
                        </svg>
                    </span> Ofertas
                </a>

                <a href="/postulaciones" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 transition">
                    <span>
                        <svg width="18" height="20" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_36_277)">
                            <path d="M26 6H27C27.7957 6 28.5587 6.31607 29.1213 6.87868C29.6839 7.44129 30 8.20435 30 9V28.5C30 29.2957 29.6839 30.0587 29.1213 30.6213C28.5587 31.1839 27.7957 31.5 27 31.5H9C8.20435 31.5 7.44129 31.1839 6.87868 30.6213C6.31607 30.0587 6 29.2957 6 28.5V9C6 8.20435 6.31607 7.44129 6.87868 6.87868C7.44129 6.31607 8.20435 6 9 6H10" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" stroke="black" stroke-opacity="0.6"/>
                            <path d="M12.9315 5.2725C13.0937 4.62348 13.4682 4.04731 13.9955 3.63556C14.5228 3.22381 15.1725 3.0001 15.8415 3H20.157C20.826 3.0001 21.4757 3.22381 22.003 3.63556C22.5303 4.04731 22.9048 4.62348 23.067 5.2725L24 9H12L12.9315 5.2725Z" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" stroke="black" stroke-opacity="0.6"/>
                            <path d="M13.5 18H22.5M13.5 24H22.5" stroke-width="3" stroke-linecap="round" stroke="black" stroke-opacity="0.6"/>
                            </g>
                            <defs>
                            <clipPath id="clip0_36_277">
                            <rect width="36" height="36" fill="white"/>
                            </clipPath>
                            </defs>
                        </svg>
                    </span> Postulaciones
                </a>
            </nav>
        </div>
    </aside>

    <main class="flex-grow p-6 md:p-10 overflow-y-auto">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Mi perfil</h1>
                <p class="text-sm text-gray-500 mt-0.5">Administra tu información profesional.</p>
            </div>
    
        <div class="flex items-center space-x-4">
            
            <a href="{{ route('profile.edit') }}" class="border border-[#2563EB] text-[#2563EB] px-5 py-2 rounded-lg text-sm font-semibold hover:bg-[#2563EB] hover:text-white transition">
                Editar perfil
            </a>

            <form method="POST" action="{{ route('logout') }}" class="border border-[#2563EB] text-[#2563EB] px-5 py-2 rounded-lg text-sm font-semibold hover:bg-[#2563EB] hover:text-white transition">
                @csrf
                <button>
                    Cerrar sesión
                </button>
            </form>
        </div>
        </div>  

        @include('partials.cuenta-desactivada')

        @if (session('status') === 'profile-updated')
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                Tu perfil se actualizó correctamente.
            </div>
        @endif

        <div class="bg-white border border-gray-200/80 rounded-2xl p-6 shadow-sm mb-6 flex items-center gap-5">
            <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data" class="relative group w-20 h-20 shrink-0">
                @csrf
                @method('PATCH')

                @if($user->photo)
                    <img src="{{ asset('storage/' . $user->photo) }}" class="w-20 h-20 rounded-full object-cover border border-gray-200">
                @else
                    <div class="w-20 h-20 bg-blue-50 text-[#2563EB] rounded-full flex items-center justify-center text-3xl">
                        <svg width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="100" height="100" rx="50" fill="#DBEAFE"/>
                            <g opacity="0.75">
                            <path d="M58.0002 40.2917C58.0002 44.8941 54.2692 48.625 49.6668 48.625C45.0645 48.625 41.3335 44.8941 41.3335 40.2917C41.3335 35.6893 45.0645 31.9583 49.6668 31.9583C54.2692 31.9583 58.0002 35.6893 58.0002 40.2917Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#2563EB"/>
                            <path d="M33 68.4167V65.5C33 63.9679 33.3018 62.4508 33.8881 61.0354C34.4744 59.6199 35.3337 58.3338 36.4171 57.2504C37.5004 56.1671 38.7866 55.3077 40.202 54.7214C41.6175 54.1351 43.1346 53.8333 44.6667 53.8333H54.6667C56.1988 53.8333 57.7158 54.1351 59.1313 54.7214C60.5468 55.3077 61.8329 56.1671 62.9162 57.2504C63.9996 58.3338 64.859 59.6199 65.4453 61.0354C66.0316 62.4508 66.3333 63.9679 66.3333 65.5V68.4167H33Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" stroke="#2563EB"/>
                            </g>
                        </svg>
                    </div>
                @endif

                <label for="dashboard-photo-upload" class="absolute bottom-0 right-0 bg-[#2563EB] text-white p-1.5 rounded-full shadow-md cursor-pointer hover:bg-blue-700 transition" title="Cambiar fotografía">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </label>

                <input id="dashboard-photo-upload" type="file" name="photo" accept="image/*" class="hidden" onchange="this.form.submit()">
            </form>
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $user->name }}</h2>
                <p class="text-sm text-gray-600 mt-0.5">Estudiante de {{ $user->specialty ?? 'Especialidad no registrada' }}</p>
                <div class="flex flex-wrap items-center gap-3 mt-2 text-xs text-gray-500">
                    <span>
                        <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11.875 6.25C11.875 9.375 7.5 13.125 7.5 13.125C7.5 13.125 3.125 9.375 3.125 6.25C3.125 5.67547 3.23816 5.10656 3.45803 4.57576C3.67789 4.04496 4.00015 3.56266 4.40641 3.15641C4.81266 2.75015 5.29496 2.42789 5.82576 2.20803C6.35656 1.98816 6.92547 1.875 7.5 1.875C8.07453 1.875 8.64344 1.98816 9.17424 2.20803C9.70504 2.42789 10.1873 2.75015 10.5936 3.15641C10.9998 3.56266 11.3221 4.04496 11.542 4.57576C11.7618 5.10656 11.875 5.67547 11.875 6.25Z" stroke-width="1.2" stroke="#7B8CA6"/>
                            <path d="M8.875 6.25C8.875 7.00939 8.25939 7.625 7.5 7.625C6.74061 7.625 6.125 7.00939 6.125 6.25C6.125 5.49061 6.74061 4.875 7.5 4.875C8.25939 4.875 8.875 5.49061 8.875 6.25Z" stroke-width="1.2" stroke="#7B8CA6"/>
                        </svg>
                    </span>
                    <span class="flex items-center gap-1">{{ $user->location ?? '' }}</span>
                    
                    @php
                        $status = $user->availability_status ?? 'Disponibilidad no registrada';
                        $statusClasses = match($status) {
                            'Disponible para trabajar' => 'bg-green-100 text-green-700 border-green-200',
                            'Disponible próximamente' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                            'No disponible' => 'bg-red-100 text-red-700 border-red-200',
                            default => 'bg-gray-100 text-gray-500 border-gray-200',
                        };
                    @endphp

                    <span class="border font-medium px-3 py-0.5 rounded-full text-xs {{ $statusClasses }}">
                        {{ $status }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <div class="space-y-6 col-6">
                <div class="bg-white border border-gray-200/80 rounded-2xl p-6 shadow-sm">
                    <h3 class="font-bold text-gray-900 text-sm flex items-center gap-2 mb-4">
                        <span class="text-[#2563EB]">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_36_242)">
                                <path d="M12 7C10 7 8.5 8.5 8.5 10.5C8.5 12.5 10 14 12 14C14 14 15.5 12.5 15.5 10.5C15.5 8.5 14 7 12 7ZM12 12C11.12 12 10.5 11.38 10.5 10.5C10.5 9.62 11.12 9 12 9C12.88 9 13.5 9.62 13.5 10.5C13.5 11.38 12.88 12 12 12Z" fill="#2563EB"/>
                                <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM8.18 19C8.59 17.84 9.69 17 11 17H13C14.3 17 15.4 17.84 15.82 19H8.19H8.18ZM17.89 19C17.6595 17.8706 17.0458 16.8556 16.1529 16.1267C15.26 15.3978 14.1427 14.9998 12.99 15H10.99C8.58 15 6.56 16.72 6.09 19H4.99V5H18.99V19H17.89Z" fill="#2563EB"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_36_242">
                                <rect width="24" height="24" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>

                        </span> Información personal
                    </h3>
                    <div class="space-y-4 text-xs">
                        <div>
                            <span class="text-gray-400 block mb-0.5">Correo electrónico</span>
                            <span class="text-gray-700 font-medium">{{ $user->email }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block mb-0.5">Teléfono</span>
                            <span class="text-gray-700 font-medium">{{ $user->phone ?? 'No registrado' }}</span>                        
                        </div>
                        <div>
                            <span class="text-gray-400 block mb-0.5">Especialidad</span>
                            <span class="text-gray-700 font-medium">{{ $user->specialty ?? 'No especificada' }}</span>
                        </div>
                        <div>
                            <span class="block text-xs text-gray-400">Nivel académico</span>
                            <span class="text-gray-700 font-medium text-xs">{{ $user->academic_level ?? 'No especificado' }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200/80 rounded-2xl p-6 shadow-sm">
                    
                    <h3 class="font-bold text-gray-900 text-sm flex items-center gap-2 mb-4">                        
                        <span class="text-[#2563EB]">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_36_315)">
                                <path d="M8.14286 6.85714V4.92857C8.14286 4.41708 8.34605 3.92654 8.70772 3.56487C9.0694 3.20319 9.55994 3 10.0714 3H13.9286C14.4401 3 14.9306 3.20319 15.2923 3.56487C15.654 3.92654 15.8571 4.41708 15.8571 4.92857V6.85714H18.4286C19.1106 6.85714 19.7646 7.12806 20.2468 7.6103C20.7291 8.09253 21 8.74659 21 9.42857V18.4286C21 19.1106 20.7291 19.7646 20.2468 20.2468C19.7646 20.7291 19.1106 21 18.4286 21H5.57143C4.88944 21 4.23539 20.7291 3.75315 20.2468C3.27092 19.7646 3 19.1106 3 18.4286V9.42857C3 8.74659 3.27092 8.09253 3.75315 7.6103C4.23539 7.12806 4.88944 6.85714 5.57143 6.85714H8.14286ZM9.42857 4.92857V6.85714H14.5714V4.92857C14.5714 4.75808 14.5037 4.59456 14.3831 4.474C14.2626 4.35344 14.0991 4.28571 13.9286 4.28571H10.0714C9.90093 4.28571 9.73742 4.35344 9.61686 4.474C9.4963 4.59456 9.42857 4.75808 9.42857 4.92857ZM4.28571 13.9286V18.4286C4.28571 18.7696 4.42117 19.0966 4.66229 19.3377C4.90341 19.5788 5.23044 19.7143 5.57143 19.7143H18.4286C18.7696 19.7143 19.0966 19.5788 19.3377 19.3377C19.5788 19.0966 19.7143 18.7696 19.7143 18.4286V13.9286C19.1769 14.3323 18.5096 14.5714 17.7857 14.5714H13.2857V15.2143C13.2857 15.3848 13.218 15.5483 13.0974 15.6689C12.9769 15.7894 12.8134 15.8571 12.6429 15.8571H11.3571C11.1866 15.8571 11.0231 15.7894 10.9026 15.6689C10.782 15.5483 10.7143 15.3848 10.7143 15.2143V14.5714H6.21429C5.51881 14.5714 4.84209 14.3459 4.28571 13.9286ZM10.7143 13.2857V12.6429C10.7143 12.4724 10.782 12.3088 10.9026 12.1883C11.0231 12.0677 11.1866 12 11.3571 12H12.6429C12.8134 12 12.9769 12.0677 13.0974 12.1883C13.218 12.3088 13.2857 12.4724 13.2857 12.6429V13.2857H17.7857C18.2972 13.2857 18.7877 13.0825 19.1494 12.7208C19.5111 12.3592 19.7143 11.8686 19.7143 11.3571V9.42857C19.7143 9.08758 19.5788 8.76055 19.3377 8.51943C19.0966 8.27832 18.7696 8.14286 18.4286 8.14286H5.57143C5.23044 8.14286 4.90341 8.27832 4.66229 8.51943C4.42117 8.76055 4.28571 9.08758 4.28571 9.42857V11.3571C4.28571 11.8686 4.4889 12.3592 4.85058 12.7208C5.21226 13.0825 5.7028 13.2857 6.21429 13.2857H10.7143Z" fill="#2563EB"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_36_315">
                                <rect width="24" height="24" rx="6" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>
                        </span> Experiencia laboral
                    </h3>
                    <div class="space-y-4">
                        @forelse($user->experiences ?? [] as $exp)
                            <div class="border-b border-gray-100 pb-3 last:border-0 last:pb-0 space-y-1.5">
                                <h4 class="font-bold text-gray-900 text-xs">{{ $exp['puesto'] }} <span class="text-gray-500 font-normal">({{ $exp['empresa'] }})</span></h4>
                
                                @if(!empty($exp['functions']))
                                    <ul class="list-disc pl-4 space-y-1 text-xs text-gray-600">
                                        @foreach($exp['functions'] as $funcion)
                                            <li>{{ $funcion }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-gray-400">Sin experiencia laboral registrada.</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="space-y-6 col-6">
                <div class="bg-white border border-gray-200/80 rounded-2xl p-6 shadow-sm">
                    <h3 class="font-bold text-gray-900 text-sm flex items-center gap-2 mb-4">
                        <span class="text-[#2563EB]">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_36_284)">
                                <path d="M19.5 15.6667V9.41666L12 5.66666L4.5 9.41666L7 10.6667L12 13.1667L17 10.6667L19.5 9.41666M17 10.6667V15.8517C17 16.1417 15.3333 17.3333 12 17.3333C8.66667 17.3333 7 16.1883 7 15.8517V10.6667" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="#2563EB"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_36_284">
                                <rect width="24" height="24" rx="8" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>
                        
                        </span> Formación académica
                    </h3>
                    
                    <div class="space-y-4">
                        @forelse($user->courses ?? [] as $course)
                            <div class="border-b border-gray-100 pb-3 last:border-0 last:pb-0">
                                <h4 class="font-bold text-gray-900 text-sm">{{ $course['name'] }}</h4>
                                <p class="text-xs text-gray-600">{{ $course['institution'] }}</p>
                                <span class="inline-block mt-1 text-[10px] font-medium bg-blue-50 text-[#2563EB] px-2 py-0.5 rounded-full">
                                    {{ $course['status'] }}
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-gray-400">Sin formación académica registrada.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white border border-gray-200/80 rounded-2xl p-6 shadow-sm">
                    <h3 class="font-bold text-gray-900 text-sm flex items-center gap-2 mb-4">
                        <span class="text-[#2563EB]">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_36_340)">
                                <path d="M12.01 5.29999C12.0153 4.91914 11.9455 4.54099 11.8046 4.18712C11.6637 3.83325 11.4545 3.51059 11.189 3.23758C10.9234 2.96457 10.6066 2.74655 10.2568 2.59597C9.90692 2.44539 9.53083 2.3652 9.14999 2.35999C8.76914 2.3652 8.39306 2.44539 8.04321 2.59597C7.69335 2.74655 7.37659 2.96457 7.11101 3.23758C6.84543 3.51059 6.63623 3.83325 6.49535 4.18712C6.35448 4.54099 6.2847 4.91914 6.28999 5.29999C6.28697 5.96509 6.50507 6.61234 6.90999 7.13999M6.28999 13.18C6.28717 12.552 6.53062 11.9479 6.96808 11.4974C7.40555 11.0468 8.00219 10.7857 8.62999 10.77M17.73 13.18C17.7328 12.552 17.4894 11.9479 17.0519 11.4974C16.6144 11.0468 16.0178 10.7857 15.39 10.77M12.01 18.64C12.0166 19.0217 11.9478 19.4009 11.8075 19.7559C11.6672 20.1109 11.4583 20.4348 11.1925 20.7089C10.9268 20.9829 10.6096 21.2019 10.2591 21.3531C9.9086 21.5043 9.53169 21.5848 9.14999 21.59C8.76829 21.5848 8.39137 21.5043 8.04086 21.3531C7.69035 21.2019 7.37314 20.9829 7.10743 20.7089C6.84171 20.4348 6.63272 20.1109 6.49245 19.7559C6.35217 19.4009 6.28337 19.0217 6.28999 18.64C6.28697 17.9749 6.50507 17.3276 6.90999 16.8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="#2563EB"/>
                                <path d="M12.0101 5.29999C12.0097 5.27312 12.0097 5.24627 12.0101 5.21944M12.0101 5.29999V18.64M12.0101 5.29999V5.21944M12.0101 5.21944C12.015 4.86591 12.0845 4.51603 12.2155 4.18712C12.3563 3.83325 12.5655 3.51059 12.8311 3.23758C13.0967 2.96457 13.4135 2.74655 13.7633 2.59597C14.1132 2.44539 14.4892 2.3652 14.8701 2.35999C15.2518 2.36519 15.6287 2.44571 15.9792 2.59691C16.3297 2.74812 16.6469 2.96704 16.9126 3.24111C17.1784 3.51519 17.3874 3.83903 17.5276 4.19405C17.6679 4.54908 17.7367 4.92831 17.7301 5.30999C17.7331 5.97509 17.515 6.62234 17.1101 7.14999M12.0101 5.21944V4.95999M12.0101 18.64C12.0095 18.6735 12.0095 18.707 12.0101 18.7405M12.0101 18.64V18.7405M12.0101 18.7405C12.0161 19.0881 12.0846 19.4321 12.2125 19.7559C12.3528 20.1109 12.5618 20.4348 12.8275 20.7089C13.0932 20.9829 13.4105 21.2019 13.761 21.3531C14.1115 21.5043 14.4884 21.5848 14.8701 21.59C15.2518 21.5848 15.6287 21.5043 15.9792 21.3531C16.3297 21.2019 16.6469 20.9829 16.9126 20.7089C17.1784 20.4348 17.3874 20.1109 17.5276 19.7559C17.6679 19.4009 17.7367 19.0217 17.7301 18.64C17.7331 17.9749 17.515 17.3276 17.1101 16.8M12.0101 18.7405V18.99M5.79009 4.95999C5.05717 4.97053 4.35831 5.27114 3.8466 5.79596C3.3349 6.32079 3.05207 7.02703 3.06009 7.75999C3.06675 8.28665 3.18675 8.75332 3.42009 9.15999C2.90853 9.37844 2.47363 9.74431 2.17086 10.2109C1.86808 10.6776 1.71115 11.2238 1.72009 11.78C1.72009 13.04 2.52009 14.11 3.63009 14.46C3.26735 14.9609 3.06826 15.5616 3.06009 16.18C3.05207 16.9129 3.3349 17.6192 3.8466 18.144C4.35831 18.6688 5.05717 18.9694 5.79009 18.98M18.2301 4.95999C19.7301 4.95999 20.9601 6.21999 20.9601 7.75999C20.9601 8.28665 20.8401 8.75332 20.6001 9.15999C21.6001 9.57999 22.3101 10.59 22.3101 11.78C22.3147 12.3724 22.1313 12.9509 21.7863 13.4325C21.4413 13.9141 20.9525 14.2738 20.3901 14.46C20.7568 14.9467 20.9468 15.52 20.9601 16.18C20.9681 16.9129 20.6853 17.6192 20.1736 18.144C19.6619 18.6688 18.963 18.9694 18.2301 18.98" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="#2563EB"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_36_340">
                                <rect width="24" height="24" fill="white"/>
                                </clipPath>
                                </defs>
                            </svg>
                        </span> Habilidades e idiomas
                    </h3>
                    
                    <div class="flex flex-wrap gap-2 mb-5">
                        @forelse($user->skills ?? [] as $skill)
                            <span class="bg-[#DBEAFE] text-[#2563EB] text-xs font-medium px-3 py-1 rounded-full">{{ $skill }}</span>
                        @empty
                            <p class="text-xs text-gray-400">Aún no has agregado habilidades.</p>
                        @endforelse
                    </div>

                    <div class="border-t border-gray-100 pt-4 space-y-1.5 text-xs text-gray-600">
                        <strong class="text-gray-900 block mb-1">Idiomas:</strong>
                        @forelse($user->languages ?? [] as $lang)
                            <p class="pl-2"> {{ $lang['name'] }} ({{ $lang['level'] }})</p>
                        @empty
                            <p class="text-gray-400 pl-2">Sin idiomas registrados.</p>
                        @endforelse
                    </div>
                </div>
            </div>
            </div>
        </div>
    </main>
</body>
</html>