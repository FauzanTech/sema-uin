/**
 * Livewire + Alpine di-bundle lewat Vite (bukan auto-inject), supaya
 * direktif & data Alpine kita terdaftar sebelum Alpine mulai.
 * Layout memakai @livewireScriptConfig, bukan @livewireScripts.
 * Plugin Alpine bawaan Livewire 3 (intersect, focus/x-trap, collapse,
 * persist, dll.) sudah ikut di bundel ini.
 */
import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';
import theme from './theme';
import { registerReveal, registerRevealMorphFix } from './animations/reveal';
import { registerCounter } from './animations/counter';

Alpine.store('theme', theme);
registerReveal(Alpine);
registerCounter(Alpine);
registerRevealMorphFix(Livewire);

Livewire.start();
