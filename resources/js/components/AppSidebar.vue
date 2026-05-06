<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { BrushCleaning } from '@lucide/vue';
import { BookOpen, FolderGit2, LayoutGrid, Home, BedDouble, CalendarDays, Users2, UserCheck } from 'lucide-vue-next';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import type { NavItem, NavGroup } from '@/types';

const mainNavItems: (NavGroup | NavItem)[] = [
    {
        title: 'OVERVIEW',
        items: [
            {
                title: 'Dashboard',
                href: dashboard(),
                icon: LayoutGrid,
            },
        ],
    },
    {
        title: 'OPERATIONS',
        items: [
            {
                title: 'Properties',
                href: '/properties',
                icon: Home,
            },
            {
                title: 'Rooms',
                href: '/rooms',
                icon: BedDouble,
            },
            {
                title: 'Housekeeping',
                href: '/housekeeping',
                icon: BrushCleaning,
            },
        ],
    },
    {
        title: 'MANAGEMENT',
        items: [
            {
                title: 'Bookings',
                href: '/bookings',
                icon: CalendarDays,
            },
            {
                title: 'Guests',
                href: '/guests',
                icon: Users2,
            },
            {
                title: 'Staff',
                href: '/staff',
                icon: UserCheck,
            },
        ],
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <!-- <NavFooter :items="footerNavItems" /> -->
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
