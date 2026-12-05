<script setup>
import { Form, Link } from '@inertiajs/vue3';
</script>

<template>
    <main class="min-h-screen bg-canvas text-ink">
        <div class="flex min-h-full flex-1 flex-col justify-center px-6 py-12 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <img class="mx-auto h-10 w-auto" src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=600" alt="Your Company" />
            <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-ink">Create your account</h2>
        </div>

        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
            <Form class="space-y-6" :action="route('auth.register.store')" method="POST" v-slot="{ errors, processing }">
                <div>
                    <label for="email" class="block text-sm/6 font-medium text-ink">Email</label>
                    <div class="mt-2">
                        <input type="email" name="email" id="email" autocomplete="email" required="" class="block w-full rounded-md bg-surface px-3 py-1.5 text-base text-ink outline-1 -outline-offset-1 outline-line placeholder:text-muted focus:outline-2 focus:-outline-offset-2 focus:outline-brand-600 sm:text-sm/6" />
                    </div>
                    <p v-if="errors.email" class="mt-2 text-sm text-danger">{{ errors.email }}</p>
                </div>
                <div>
                    <label for="password" class="block text-sm/6 font-medium text-ink">Password</label>
                    <div class="mt-2">
                        <input type="password" name="password" id="password" required="" class="block w-full rounded-md bg-surface px-3 py-1.5 text-base text-ink outline-1 -outline-offset-1 outline-line placeholder:text-muted focus:outline-2 focus:-outline-offset-2 focus:outline-brand-600 sm:text-sm/6" />
                    </div>
                    <p v-if="errors.password" class="mt-2 text-sm text-danger">{{ errors.password }}</p>
                </div>
                <div>
                    <label for="confirm_password" class="block text-sm/6 font-medium text-ink">Confirm password</label>
                    <div class="mt-2">
                        <input type="password" name="passwordConfirmation" id="confirm_password" required="" class="block w-full rounded-md bg-surface px-3 py-1.5 text-base text-ink outline-1 -outline-offset-1 outline-line placeholder:text-muted focus:outline-2 focus:-outline-offset-2 focus:outline-brand-600 sm:text-sm/6" />
                    </div>
                    <p v-if="errors.confirm_password" class="mt-2 text-sm text-danger">{{ errors.confirm_password }}</p>
                </div>
                <div>
                    <button type="submit" :disabled="processing" class="flex w-full justify-center rounded-md bg-brand-600 px-3 py-1.5 text-sm/6 font-semibold text-inverse shadow-xs hover:bg-brand-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus:outline-brand-600 disabled:opacity-50">Create account</button>
                </div>
            </Form>
            <p class="mt-10 text-center text-sm/6 text-muted">
                <Link href="/" class="font-semibold text-brand-600 hover:text-brand-700">
                    Back to landing page
                </Link>
            </p>
        </div>
    </div>
    </main>
</template>
