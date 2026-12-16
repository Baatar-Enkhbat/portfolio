/** 共通ユーティリティ */
export const $ = (sel, root = document) => root.querySelector(sel);
export const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
export const reducedMotion = () => matchMedia('(prefers-reduced-motion: reduce)').matches;
export const isDark = () => document.documentElement.classList.contains('dark');
export const parseJSON = (str, fallback = []) => { try { return JSON.parse(str ?? ''); } catch { return fallback; } };
