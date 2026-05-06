<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import type { NavItem, NavGroup } from '@/types';

defineProps<{
    items: (NavGroup | NavItem)[];
}>();

const { isCurrentUrl } = useCurrentUrl();

const isNavGroup = (item: NavGroup | NavItem): item is NavGroup => {
    return 'items' in item && Array.isArray((item as NavGroup).items);
};
</script>

<template>
    <template v-for="group in items" :key="group.title">
        <SidebarGroup class="px-2 py-0">
            <SidebarGroupLabel class="uppercase text-[10px] font-semibold text-muted-foreground">
                {{ group.title }}
            </SidebarGroupLabel>
            <SidebarMenu>
                <template v-if="isNavGroup(group)">
                    <SidebarMenuItem v-for="item in group.items" :key="item.title">
                        <SidebarMenuButton
                            as-child
                            :is-active="isCurrentUrl(item.href)"
                            :tooltip="item.title"
                        >
                            <Link :href="item.href">
                                <component :is="item.icon" />
                                <span>{{ item.title }}</span>
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </template>
                <template v-else>
                    <SidebarMenuItem>
                        <SidebarMenuButton
                            as-child
                            :is-active="isCurrentUrl(group.href)"
                            :tooltip="group.title"
                        >
                            <Link :href="group.href">
                                <component :is="group.icon" />
                                <span>{{ group.title }}</span>
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </template>
            </SidebarMenu>
        </SidebarGroup>
    </template>
</template>
