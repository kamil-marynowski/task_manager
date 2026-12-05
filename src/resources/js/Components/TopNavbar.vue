<script setup>
import { Link } from '@inertiajs/vue3';
import logo from '../Assets/img/task-manager-mark-v1.png';
</script>

<template>
    <nav class="relative bg-surface shadow-sm">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 justify-between">
                <div class="flex">
                    <div class="flex shrink-0 items-center">
                        <img :src="logo" alt="Task Manager" class="h-12 w-auto" />
                    </div>
                    <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                        <!-- Current: "border-brand-600 text-ink", Default: "border-transparent text-muted hover:border-line hover:text-ink" -->
                        <a href="#" class="inline-flex items-center border-b-2 border-brand-600 px-1 pt-1 text-sm font-medium text-ink">Home</a>
<!--                        <a href="#" class="inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium text-muted hover:border-line hover:text-ink">Team</a>-->
<!--                        <a href="#" class="inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium text-muted hover:border-line hover:text-ink">Projects</a>-->
<!--                        <a href="#" class="inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium text-muted hover:border-line hover:text-ink">Calendar</a>-->
                    </div>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center">
<!--                    <button type="button" class="relative rounded-full p-1 text-muted hover:text-muted focus:outline-2 focus:outline-offset-2 focus:outline-brand-600">-->
<!--                        <span class="absolute -inset-1.5"></span>-->
<!--                        <span class="sr-only">View notifications</span>-->
<!--                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">-->
<!--                            <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" stroke-linecap="round" stroke-linejoin="round" />-->
<!--                        </svg>-->
<!--                    </button>-->

                    <!-- Profile dropdown -->
                    <el-dropdown class="relative ml-3">
                        <button class="relative flex rounded-full focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600 cursor-pointer">
                            <span class="absolute -inset-1.5"></span>
                            <span class="sr-only">Open user menu</span>
                            <span class="material-symbols-outlined" style="font-size: 32px;">account_circle</span>
                        </button>

                        <el-menu anchor="bottom end" popover class="w-48 origin-top-right rounded-md bg-surface py-1 shadow-lg outline outline-line transition transition-discrete [--anchor-gap:--spacing(2)] data-closed:scale-95 data-closed:transform data-closed:opacity-0 data-enter:duration-200 data-enter:ease-out data-leave:duration-75 data-leave:ease-in">
                            <a href="/sign-in" class="block px-4 py-2 text-sm text-ink focus:bg-canvas focus:outline-hidden">Sign in</a>
                            <Link href="/sign-up" class="block px-4 py-2 text-sm text-ink focus:bg-canvas focus:outline-hidden">
                                Sing up
                            </Link>
                        </el-menu>
                    </el-dropdown>
                </div>
                <div class="-mr-2 flex items-center sm:hidden">
                    <!-- Mobile menu button -->
                    <button type="button" command="--toggle" commandfor="mobile-menu" class="relative inline-flex items-center justify-center rounded-md p-2 text-muted hover:bg-canvas hover:text-muted focus:outline-2 focus:-outline-offset-1 focus:outline-brand-600">
                        <span class="absolute -inset-0.5"></span>
                        <span class="sr-only">Open main menu</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 in-aria-expanded:hidden">
                            <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 not-in-aria-expanded:hidden">
                            <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <el-disclosure id="mobile-menu" hidden class="block sm:hidden">
            <div class="space-y-1 pt-2 pb-3">
                <!-- Current: "bg-brand-50 border-brand-600 text-brand-700", Default: "border-transparent text-muted hover:border-line hover:bg-canvas hover:text-ink" -->
                <a href="#" class="block border-l-4 border-brand-600 bg-brand-50 py-2 pr-4 pl-3 text-base font-medium text-brand-700">Dashboard</a>
                <a href="#" class="block border-l-4 border-transparent py-2 pr-4 pl-3 text-base font-medium text-muted hover:border-line hover:bg-canvas hover:text-ink">Team</a>
                <a href="#" class="block border-l-4 border-transparent py-2 pr-4 pl-3 text-base font-medium text-muted hover:border-line hover:bg-canvas hover:text-ink">Projects</a>
                <a href="#" class="block border-l-4 border-transparent py-2 pr-4 pl-3 text-base font-medium text-muted hover:border-line hover:bg-canvas hover:text-ink">Calendar</a>
            </div>
            <div class="border-t border-line pt-4 pb-3">
                <div class="flex items-center px-4">
                    <div class="shrink-0">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="size-10 rounded-full bg-canvas outline -outline-offset-1 outline-line" />
                    </div>
                    <div class="ml-3">
                        <div class="text-base font-medium text-ink">Tom Cook</div>
                        <div class="text-sm font-medium text-muted">tom@example.com</div>
                    </div>
                    <button type="button" class="relative ml-auto shrink-0 rounded-full p-1 text-muted hover:text-muted focus:outline-2 focus:outline-offset-2 focus:outline-brand-600">
                        <span class="absolute -inset-1.5"></span>
                        <span class="sr-only">View notifications</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                            <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
                <div class="mt-3 space-y-1">
                    <a href="#" class="block px-4 py-2 text-base font-medium text-muted hover:bg-canvas hover:text-ink">Your profile</a>
                    <a href="#" class="block px-4 py-2 text-base font-medium text-muted hover:bg-canvas hover:text-ink">Settings</a>
                    <a href="#" class="block px-4 py-2 text-base font-medium text-muted hover:bg-canvas hover:text-ink">Sign out</a>
                </div>
            </div>
        </el-disclosure>
    </nav>
</template>
