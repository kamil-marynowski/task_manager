<script setup>
import logo from './../../Assets/img/task-manager-mark-v1.png'
</script>

<template>
    <div class="min-h-screen bg-canvas text-ink">
        <div class="flex min-h-full flex-1 flex-col justify-center px-6 py-12 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <img class="mx-auto h-12 w-auto" :src="logo" alt="Task Manager" />
            <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-ink">Sign in to your account</h2>
        </div>

        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
            <form class="space-y-6" :action="route('auth.login.login')" method="POST">
                <div>
                    <label for="email" class="block text-sm/6 font-medium text-ink">Email address</label>
                    <div class="mt-2">
                        <input type="email" name="email" id="email" autocomplete="email" required="" class="block w-full rounded-md bg-surface px-3 py-1.5 text-base text-ink outline-1 -outline-offset-1 outline-line placeholder:text-muted focus:outline-2 focus:-outline-offset-2 focus:outline-brand-600 sm:text-sm/6" />
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm/6 font-medium text-ink">Password</label>
                        <div class="text-sm">
                            <a href="#" class="font-semibold text-brand-600 hover:text-brand-700">Forgot password?</a>
                        </div>
                    </div>
                    <div class="mt-2">
                        <input type="password" name="password" id="password" autocomplete="current-password" required="" class="block w-full rounded-md bg-surface px-3 py-1.5 text-base text-ink outline-1 -outline-offset-1 outline-line placeholder:text-muted focus:outline-2 focus:-outline-offset-2 focus:outline-brand-600 sm:text-sm/6" />
                    </div>
                </div>

                <div>
                    <button type="submit" class="flex w-full justify-center rounded-md bg-brand-600 px-3 py-1.5 text-sm/6 font-semibold text-inverse shadow-xs hover:bg-brand-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">Sign in</button>
                </div>
            </form>

            <p class="mt-10 text-center text-sm/6 text-muted">
                Not have an account yet?
                {{ ' ' }}
                <a href="/sign-up" class="font-semibold text-brand-600 hover:text-brand-700">Create free account</a>
            </p>
        </div>
    </div>
    </div>
</template>

