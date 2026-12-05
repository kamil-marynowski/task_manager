<script setup>
import { ref } from 'vue'
import {
    Dialog,
    DialogPanel,
    Menu,
    MenuButton,
    MenuItem,
    MenuItems,
    TransitionChild,
    TransitionRoot,
} from '@headlessui/vue'
import {
    Bars3Icon,
    BellIcon,
    CalendarIcon,
    ChartPieIcon,
    Cog6ToothIcon,
    DocumentDuplicateIcon,
    FolderIcon,
    HomeIcon,
    UsersIcon,
    XMarkIcon,
} from '@heroicons/vue/24/outline'
import { ChevronDownIcon, MagnifyingGlassIcon } from '@heroicons/vue/20/solid'
import logo from '../Assets/img/task-manager-mark-v1.png';
import NavigationItem from "../Components/NavigationItem.vue";


const navigation = [
    { name: 'Dashboard', href: '#', icon: HomeIcon, current: true},
    { name: 'Boards', href: '#', icon: DocumentDuplicateIcon, current: false}
    // { name: 'Dashboard', href: '#', icon: HomeIcon, current: true },
    // { name: 'Team', href: '#', icon: UsersIcon, current: false },
    // { name: 'Projects', href: '#', icon: FolderIcon, current: false },
    // { name: 'Calendar', href: '#', icon: CalendarIcon, current: false },
    // { name: 'Documents', href: '#', icon: DocumentDuplicateIcon, current: false },
    // { name: 'Reports', href: '#', icon: ChartPieIcon, current: false },
]
const teams = [
    // { id: 1, name: 'Heroicons', href: '#', initial: 'H', current: false },
    // { id: 2, name: 'Tailwind Labs', href: '#', initial: 'T', current: false },
    // { id: 3, name: 'Workcation', href: '#', initial: 'W', current: false },
]
const userNavigation = [
    { name: 'Your profile', href: '#' },
    { name: 'Sign out', href: '#' },
]

const sidebarOpen = ref(false)
</script>

<template>
    <main class="min-h-screen bg-canvas text-ink">
            <div>
            <TransitionRoot as="template" :show="sidebarOpen">
                <Dialog class="relative z-50 lg:hidden" @close="sidebarOpen = false">
                    <TransitionChild as="template" enter="transition-opacity ease-linear duration-300" enter-from="opacity-0" enter-to="" leave="transition-opacity ease-linear duration-300" leave-from="" leave-to="opacity-0">
                        <div class="fixed inset-0 bg-ink/80"></div>
                    </TransitionChild>

                    <div class="fixed inset-0 flex">
                        <TransitionChild as="template" enter="transition ease-in-out duration-300 transform" enter-from="-translate-x-full" enter-to="translate-x-0" leave="transition ease-in-out duration-300 transform" leave-from="translate-x-0" leave-to="-translate-x-full">
                            <DialogPanel class="relative mr-16 flex w-full max-w-xs flex-1">
                                <TransitionChild as="template" enter="ease-in-out duration-300" enter-from="opacity-0" enter-to="" leave="ease-in-out duration-300" leave-from="" leave-to="opacity-0">
                                    <div class="absolute top-0 left-full flex w-16 justify-center pt-5">
                                        <button type="button" class="-m-2.5 p-2.5" @click="sidebarOpen = false">
                                            <span class="sr-only">Close sidebar</span>
                                            <XMarkIcon class="size-6 text-inverse" aria-hidden="true" />
                                        </button>
                                    </div>
                                </TransitionChild>

                                <!-- Sidebar component, swap this element with another sidebar if you like -->
                                <div class="relative flex grow flex-col gap-y-5 overflow-y-auto bg-surface px-6 pb-4">
                                    <div class="relative flex h-16 shrink-0 items-center">
                                        <img class="h-8 w-auto" :src="logo" alt="Task Manager" />
                                    </div>
                                    <nav class="relative flex flex-1 flex-col">
                                        <ul role="list" class="flex flex-1 flex-col gap-y-7">
                                            <li>
                                                <ul role="list" class="-mx-2 space-y-1">
                                                    <NavigationItem
                                                        v-for="item in navigation"
                                                        :key="item.name"
                                                    />


                                                    <li v-for="item in navigation" :key="item.name">
                                                        <a :href="item.href" :class="[item.current ? 'bg-brand-50 text-brand-700' : 'text-ink hover:bg-canvas hover:text-brand-600', 'group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold']">
                                                            <component :is="item.icon" :class="[item.current ? 'text-brand-600' : 'text-muted group-hover:text-brand-600', 'size-6 shrink-0']" aria-hidden="true" />
                                                            {{ item.name }}
                                                        </a>
                                                    </li>
                                                </ul>
                                            </li>
<!--                                            <li>-->
<!--                                                <div class="text-xs/6 font-semibold text-muted">Your teams</div>-->
<!--                                                <ul role="list" class="-mx-2 mt-2 space-y-1">-->
<!--                                                    <li v-for="team in teams" :key="team.name">-->
<!--                                                        <a :href="team.href" :class="[team.current ? 'bg-brand-50 text-brand-700' : 'text-ink hover:bg-canvas hover:text-brand-600', 'group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold']">-->
<!--                                                            <span :class="[team.current ? 'border-brand-600 text-brand-600' : 'border-line text-muted group-hover:border-brand-600 group-hover:text-brand-600', 'flex size-6 shrink-0 items-center justify-center rounded-lg border bg-surface text-[0.625rem] font-medium']">{{ team.initial }}</span>-->
<!--                                                            <span class="truncate">{{ team.name }}</span>-->
<!--                                                        </a>-->
<!--                                                    </li>-->
<!--                                                </ul>-->
<!--                                            </li>-->
                                            <li class="mt-auto">
                                                <a href="#" class="group -mx-2 flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold text-ink hover:bg-canvas hover:text-brand-600">
                                                    <Cog6ToothIcon class="size-6 shrink-0 text-muted group-hover:text-brand-600" aria-hidden="true" />
                                                    Settings
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </Dialog>
            </TransitionRoot>

            <!-- Static sidebar for desktop -->
            <div class="hidden bg-surface lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-72 lg:flex-col">
                <!-- Sidebar component, swap this element with another sidebar if you like -->
                <div class="flex grow flex-col gap-y-5 overflow-y-auto border-r border-line bg-surface px-6 pb-4">
                    <div class="flex h-16 shrink-0 items-center">
                        <img class="h-8 w-auto" :src="logo" alt="Task Manager" />
                    </div>
                    <nav class="flex flex-1 flex-col">
                        <ul role="list" class="flex flex-1 flex-col gap-y-7">
                            <li>
                                <ul role="list" class="-mx-2 space-y-1">
                                    <li v-for="item in navigation" :key="item.name">
                                        <a :href="item.href" :class="[item.current ? 'bg-brand-50 text-brand-700' : 'text-ink hover:bg-canvas hover:text-brand-600', 'group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold']">
                                            <component :is="item.icon" :class="[item.current ? 'text-brand-600' : 'text-muted group-hover:text-brand-600', 'size-6 shrink-0']" aria-hidden="true" />
                                            {{ item.name }}
                                        </a>
                                    </li>
                                </ul>
                            </li>
<!--                            <li>-->
<!--                                <div class="text-xs/6 font-semibold text-muted">Your teams</div>-->
<!--                                <ul role="list" class="-mx-2 mt-2 space-y-1">-->
<!--                                    <li v-for="team in teams" :key="team.name">-->
<!--                                        <a :href="team.href" :class="[team.current ? 'bg-brand-50 text-brand-700' : 'text-ink hover:bg-canvas hover:text-brand-600', 'group flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold']">-->
<!--                                            <span :class="[team.current ? 'border-brand-600 text-brand-600' : 'border-line text-muted group-hover:border-brand-600 group-hover:text-brand-600', 'flex size-6 shrink-0 items-center justify-center rounded-lg border bg-surface text-[0.625rem] font-medium']">{{ team.initial }}</span>-->
<!--                                            <span class="truncate">{{ team.name }}</span>-->
<!--                                        </a>-->
<!--                                    </li>-->
<!--                                </ul>-->
<!--                            </li>-->
                            <li class="mt-auto">
                                <a href="#" class="group -mx-2 flex gap-x-3 rounded-md p-2 text-sm/6 font-semibold text-ink hover:bg-canvas hover:text-brand-600">
                                    <Cog6ToothIcon class="size-6 shrink-0 text-muted group-hover:text-brand-600" aria-hidden="true" />
                                    Settings
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>

            <div class="lg:pl-72">
                <div class="sticky top-0 z-40 flex h-16 shrink-0 items-center gap-x-4 border-b border-line bg-surface px-4 shadow-xs sm:gap-x-6 sm:px-6 lg:px-8">
                    <button type="button" class="-m-2.5 p-2.5 text-ink hover:text-ink lg:hidden" @click="sidebarOpen = true">
                        <span class="sr-only">Open sidebar</span>
                        <Bars3Icon class="size-6" aria-hidden="true" />
                    </button>

                    <!-- Separator -->
                    <div class="h-6 w-px bg-line lg:hidden" aria-hidden="true"></div>

                    <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
                        <form class="grid flex-1 grid-cols-1" action="#" method="GET">
                            <input name="search" aria-label="Search" class="col-start-1 row-start-1 block size-full bg-surface pl-8 text-base text-ink outline-hidden placeholder:text-muted sm:text-sm/6" placeholder="Search" />
                            <MagnifyingGlassIcon class="pointer-events-none col-start-1 row-start-1 size-5 self-center text-muted" aria-hidden="true" />
                        </form>
                        <div class="flex items-center gap-x-4 lg:gap-x-6">
                            <button type="button" class="-m-2.5 p-2.5 text-muted hover:text-muted">
                                <span class="sr-only">View notifications</span>
                                <BellIcon class="size-6" aria-hidden="true" />
                            </button>

                            <!-- Separator -->
                            <div class="hidden lg:block lg:h-6 lg:w-px lg:bg-line" aria-hidden="true"></div>

                            <!-- Profile dropdown -->
                            <Menu as="div" class="relative">
                                <MenuButton class="relative flex items-center">
                                    <span class="absolute -inset-1.5"></span>
                                    <span class="sr-only">Open user menu</span>
                                    <img class="size-8 rounded-full bg-canvas outline -outline-offset-1 outline-line" src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" />
                                    <span class="hidden lg:flex lg:items-center">
                  <span class="ml-4 text-sm/6 font-semibold text-ink" aria-hidden="true">Tom Cook</span>
                  <ChevronDownIcon class="ml-2 size-5 text-muted" aria-hidden="true" />
                </span>
                                </MenuButton>
                                <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform scale-100" leave-to-class="transform opacity-0 scale-95">
                                    <MenuItems class="absolute right-0 z-10 mt-2.5 w-32 origin-top-right rounded-md bg-surface py-2 shadow-lg outline-1 outline-line">
                                        <MenuItem v-for="item in userNavigation" :key="item.name" v-slot="{ active }">
                                            <a :href="item.href" :class="[active ? 'bg-canvas outline-hidden' : '', 'block px-3 py-1 text-sm/6 text-ink']">{{ item.name }}</a>
                                        </MenuItem>
                                    </MenuItems>
                                </transition>
                            </Menu>
                        </div>
                    </div>
                </div>

                <main class="py-10">
                    <div class="px-4 sm:px-6 lg:px-8">
                        <slot />
                    </div>
                </main>
            </div>
        </div>
        </main>
</template>

<style scoped>

</style>
