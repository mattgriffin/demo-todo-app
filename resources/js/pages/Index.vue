<script setup lang="ts">
import { ref, computed, watch, onMounted, nextTick } from 'vue'
import { router, useForm, usePage } from '@inertiajs/vue3'
import type { Folder, TodoList, TodoItem } from '@/types'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Textarea } from '@/components/ui/textarea'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Checkbox } from '@/components/ui/checkbox'
import { Badge } from '@/components/ui/badge'
import { Separator } from '@/components/ui/separator'
import { ScrollArea } from '@/components/ui/scroll-area'
import {
    Dialog, DialogContent, DialogDescription, DialogFooter,
    DialogHeader, DialogTitle, DialogTrigger
} from '@/components/ui/dialog'
import {
    AlertDialog, AlertDialogAction, AlertDialogCancel,
    AlertDialogContent, AlertDialogDescription, AlertDialogFooter,
    AlertDialogHeader, AlertDialogTitle, AlertDialogTrigger
} from '@/components/ui/alert-dialog'
import {
    DropdownMenu, DropdownMenuContent, DropdownMenuItem,
    DropdownMenuTrigger
} from '@/components/ui/dropdown-menu'
import {
    FolderIcon, Plus, ListTodo, MoreHorizontal, Pencil,
    Trash2, Check, Flag, ChevronRight, ArrowLeft, HelpCircle
} from 'lucide-vue-next'
import { driver } from 'driver.js'
import 'driver.js/dist/driver.css'

// --- Tour definitions ---

const TOUR_KEYS = {
    home: 'tour-home-completed',
    folder: 'tour-folder-completed',
    list: 'tour-list-completed',
}

function runTour(key: string, steps: Parameters<typeof driver>[0]['steps']) {
    const driverObj = driver({
        showProgress: true,
        animate: true,
        smoothScroll: true,
        steps,
        onDestroyed: () => {
            localStorage.setItem(key, 'true')
        },
    })
    driverObj.drive()
}

const welcomeStep = (title: string, description: string) => ({
    popover: {
        title,
        description: description + '\n\nYou can restart this tour anytime by clicking the ? button in the sidebar.',
        showButtons: ['next' as const, 'close' as const],
        nextBtnText: 'Show Me Around',
        doneBtnText: 'Skip',
    },
})

function startHomeTour() {
    runTour(TOUR_KEYS.home, [
        welcomeStep(
            'Welcome to Todo App!',
            'This is your home base for organizing tasks. Let us give you a quick tour of how folders work.',
        ),
        {
            element: '[data-sidebar]',
            popover: {
                title: 'Sidebar',
                description: 'This is your folder navigation. All your folders appear here for quick access.',
                side: 'right' as const,
                align: 'start' as const,
            },
        },
        {
            element: '[data-create-folder]',
            popover: {
                title: 'Create a Folder',
                description: 'Click this button to create a new folder. Folders help you organize your todo lists.',
                side: 'bottom' as const,
                align: 'end' as const,
            },
        },
        {
            element: '[data-folder-id]',
            popover: {
                title: 'Your Folders',
                description: 'Click any folder to see the todo lists inside it. Use the ••• menu to edit or delete.',
                side: 'right' as const,
                align: 'center' as const,
            },
        },
        {
            popover: {
                title: 'Ready to Go!',
                description: 'Select a folder to get started, then create lists and add items. Happy organizing!',
            },
        },
    ])
}

function startFolderTour() {
    runTour(TOUR_KEYS.folder, [
        welcomeStep(
            'Welcome to Your Folder!',
            'This is where you manage your todo lists. Let us show you how to create and organize lists.',
        ),
        {
            element: '[data-create-list]',
            popover: {
                title: 'Create a List',
                description: 'Click here to create a new todo list inside this folder.',
                side: 'bottom' as const,
                align: 'end' as const,
            },
        },
        {
            element: '[data-list-id]',
            popover: {
                title: 'Your Lists',
                description: 'Each card is a todo list. You can see how many items are done at a glance.',
                side: 'bottom' as const,
                align: 'center' as const,
            },
        },
        {
            popover: {
                title: 'Open a List',
                description: 'Click any list card to view and manage its items.',
            },
        },
    ])
}

function startListTour() {
    runTour(TOUR_KEYS.list, [
        welcomeStep(
            'Welcome to Your List!',
            'This is where you manage individual todo items. Let us show you how to add and track tasks.',
        ),
        {
            element: '[data-add-item]',
            popover: {
                title: 'Add Items',
                description: 'Type a title, pick a priority, and click Add to create a new todo item.',
                side: 'bottom' as const,
                align: 'center' as const,
            },
        },
        {
            element: '[data-item-id]',
            popover: {
                title: 'Your Items',
                description: 'Check the box to mark items complete. Hover to see edit and delete buttons.',
                side: 'bottom' as const,
                align: 'start' as const,
            },
        },
        {
            popover: {
                title: 'You\'re All Set!',
                description: 'Use the breadcrumbs at the top to navigate back to the folder or home view.',
            },
        },
    ])
}

// Determine which tour applies to the current view and start it
function startCurrentTour() {
    if (props.selectedList) {
        startListTour()
    } else if (props.selectedFolderId) {
        startFolderTour()
    } else {
        startHomeTour()
    }
}

const props = defineProps<{
    folders: Folder[]
    selectedFolderId: number | null
    selectedList: TodoList | null
}>()

const selectedFolder = computed(() =>
    props.folders.find(f => f.id === props.selectedFolderId) ?? null
)

// Auto-start tour on first visit for each view (1s delay)
function autoStartTour() {
    setTimeout(() => {
        if (props.selectedList) {
            if (!localStorage.getItem(TOUR_KEYS.list)) startListTour()
        } else if (props.selectedFolderId) {
            if (!localStorage.getItem(TOUR_KEYS.folder)) startFolderTour()
        } else {
            if (!localStorage.getItem(TOUR_KEYS.home)) startHomeTour()
        }
    }, 1000)
}

onMounted(() => {
    nextTick(() => autoStartTour())
})

// Re-check when view changes within the same component instance
watch(() => [props.selectedFolderId, props.selectedList?.id], () => {
    nextTick(() => {
        if (props.selectedList) {
            if (!localStorage.getItem(TOUR_KEYS.list)) setTimeout(() => startListTour(), 1000)
        } else if (props.selectedFolderId) {
            if (!localStorage.getItem(TOUR_KEYS.folder)) setTimeout(() => startFolderTour(), 1000)
        }
    })
})

// Folder dialog
const showFolderDialog = ref(false)
const editingFolder = ref<Folder | null>(null)
const folderForm = useForm({
    name: '',
    color: '#6366f1',
})

function openCreateFolder() {
    editingFolder.value = null
    folderForm.name = ''
    folderForm.color = '#6366f1'
    showFolderDialog.value = true
}

function openEditFolder(folder: Folder) {
    editingFolder.value = folder
    folderForm.name = folder.name
    folderForm.color = folder.color
    showFolderDialog.value = true
}

function submitFolder() {
    if (editingFolder.value) {
        folderForm.put(`/folders/${editingFolder.value.id}`, {
            preserveScroll: true,
            onSuccess: () => { showFolderDialog.value = false },
        })
    } else {
        folderForm.post('/folders', {
            preserveScroll: true,
            onSuccess: () => { showFolderDialog.value = false },
        })
    }
}

function deleteFolder(folder: Folder) {
    router.delete(`/folders/${folder.id}`, { preserveScroll: true })
}

function selectFolder(folderId: number) {
    router.get('/', { folder: folderId }, { preserveState: true, preserveScroll: true })
}

function goBack() {
    router.get('/', {}, { preserveState: true, preserveScroll: true })
}

// List dialog
const showListDialog = ref(false)
const editingList = ref<TodoList | null>(null)
const listForm = useForm({
    folder_id: 0,
    name: '',
    description: '',
})

function openCreateList() {
    if (!selectedFolder.value) return
    editingList.value = null
    listForm.folder_id = selectedFolder.value.id
    listForm.name = ''
    listForm.description = ''
    showListDialog.value = true
}

function openEditList(list: TodoList) {
    editingList.value = list
    listForm.name = list.name
    listForm.description = list.description ?? ''
    showListDialog.value = true
}

function submitList() {
    if (editingList.value) {
        listForm.put(`/lists/${editingList.value.id}`, {
            preserveScroll: true,
            onSuccess: () => { showListDialog.value = false },
        })
    } else {
        listForm.post('/lists', {
            preserveScroll: true,
            onSuccess: () => { showListDialog.value = false },
        })
    }
}

function deleteList(list: TodoList) {
    router.delete(`/lists/${list.id}`, { preserveScroll: true })
}

function selectList(listId: number) {
    router.get('/', { folder: props.selectedFolderId, list: listId }, { preserveState: true, preserveScroll: true })
}

// Item form
const newItemTitle = ref('')
const newItemPriority = ref<'low' | 'medium' | 'high'>('medium')

function addItem() {
    if (!newItemTitle.value.trim() || !props.selectedList) return
    router.post('/items', {
        todo_list_id: props.selectedList.id,
        title: newItemTitle.value.trim(),
        priority: newItemPriority.value,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            newItemTitle.value = ''
            newItemPriority.value = 'medium'
        },
    })
}

function toggleItem(item: TodoItem) {
    router.patch(`/items/${item.id}/toggle`, {}, { preserveScroll: true })
}

function deleteItem(item: TodoItem) {
    router.delete(`/items/${item.id}`, { preserveScroll: true })
}

// Edit item dialog
const showItemDialog = ref(false)
const editingItem = ref<TodoItem | null>(null)
const itemForm = useForm({
    title: '',
    notes: '',
    priority: 'medium' as 'low' | 'medium' | 'high',
    due_date: '',
})

function openEditItem(item: TodoItem) {
    editingItem.value = item
    itemForm.title = item.title
    itemForm.notes = item.notes ?? ''
    itemForm.priority = item.priority
    itemForm.due_date = item.due_date ?? ''
    showItemDialog.value = true
}

function submitItem() {
    if (!editingItem.value) return
    itemForm.put(`/items/${editingItem.value.id}`, {
        preserveScroll: true,
        onSuccess: () => { showItemDialog.value = false },
    })
}

const priorityColors: Record<string, string> = {
    low: 'bg-slate-100 text-slate-700',
    medium: 'bg-blue-100 text-blue-700',
    high: 'bg-red-100 text-red-700',
}

const folderColors = [
    '#6366f1', '#8b5cf6', '#ec4899', '#ef4444',
    '#f97316', '#eab308', '#22c55e', '#06b6d4',
]
</script>

<template>
    <div class="flex h-screen w-full bg-background">
        <!-- Sidebar -->
        <div class="w-72 border-r border-border bg-muted/30 flex flex-col" data-sidebar>
            <div class="p-4 border-b border-border">
                <div class="flex items-center justify-between">
                    <a href="/" class="flex items-center gap-2 hover:opacity-80 transition-opacity" @click.prevent="goBack">
                        <ListTodo class="h-5 w-5 text-primary" />
                        <h1 class="font-semibold text-lg">Todo App</h1>
                    </a>
                    <div class="flex items-center gap-1">
                        <Button variant="ghost" size="icon" @click="startCurrentTour" title="Start Tour">
                            <HelpCircle class="h-4 w-4" />
                        </Button>
                        <Button variant="ghost" size="icon" @click="openCreateFolder" data-create-folder>
                            <Plus class="h-4 w-4" />
                        </Button>
                    </div>
                </div>
            </div>
            <ScrollArea class="flex-1">
                <div class="p-2">
                    <div
                        v-for="folder in folders"
                        :key="folder.id"
                        class="group"
                    >
                        <button
                            class="w-full flex items-center gap-2 px-3 py-2 rounded-md text-sm hover:bg-accent transition-colors"
                            :class="{ 'bg-accent': selectedFolderId === folder.id }"
                            @click="selectFolder(folder.id)"
                            :data-folder-id="folder.id"
                        >
                            <FolderIcon class="h-4 w-4 shrink-0" :style="{ color: folder.color }" />
                            <span class="truncate flex-1 text-left">{{ folder.name }}</span>
                            <span class="text-xs text-muted-foreground">{{ folder.todo_lists_count }}</span>
                            <DropdownMenu>
                                <DropdownMenuTrigger as-child @click.stop>
                                    <button class="opacity-0 group-hover:opacity-100 p-0.5 hover:bg-accent rounded">
                                        <MoreHorizontal class="h-3.5 w-3.5" />
                                    </button>
                                </DropdownMenuTrigger>
                                <DropdownMenuContent align="end">
                                    <DropdownMenuItem @click="openEditFolder(folder)">
                                        <Pencil class="h-3.5 w-3.5 mr-2" /> Edit
                                    </DropdownMenuItem>
                                    <DropdownMenuItem class="text-destructive" @click="deleteFolder(folder)">
                                        <Trash2 class="h-3.5 w-3.5 mr-2" /> Delete
                                    </DropdownMenuItem>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        </button>
                    </div>
                    <p v-if="folders.length === 0" class="text-sm text-muted-foreground text-center py-8">
                        No folders yet. Create one to get started.
                    </p>
                </div>
            </ScrollArea>
        </div>

        <!-- Main content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- No folder selected -->
            <div v-if="!selectedFolder" class="flex-1 flex items-center justify-center">
                <div class="text-center text-muted-foreground">
                    <FolderIcon class="h-12 w-12 mx-auto mb-3 opacity-30" />
                    <p class="text-lg">Select a folder to view lists</p>
                    <p class="text-sm mt-1">Or create a new folder to get started</p>
                </div>
            </div>

            <!-- Folder selected, no list selected -->
            <template v-else-if="!selectedList">
                <div class="p-6 border-b border-border">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <FolderIcon class="h-6 w-6" :style="{ color: selectedFolder.color }" />
                            <h2 class="text-xl font-semibold">{{ selectedFolder.name }}</h2>
                            <Badge variant="secondary">{{ selectedFolder.todo_lists_count }} lists</Badge>
                        </div>
                        <Button @click="openCreateList" data-create-list>
                            <Plus class="h-4 w-4 mr-1" /> New List
                        </Button>
                    </div>
                </div>
                <ScrollArea class="flex-1">
                    <div class="p-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        <Card
                            v-for="list in selectedFolder.todo_lists"
                            :key="list.id"
                            class="cursor-pointer hover:shadow-md transition-shadow group"
                            @click="selectList(list.id)"
                            :data-list-id="list.id"
                        >
                            <CardHeader class="pb-2">
                                <div class="flex items-center justify-between">
                                    <CardTitle class="text-base">{{ list.name }}</CardTitle>
                                    <DropdownMenu>
                                        <DropdownMenuTrigger as-child @click.stop>
                                            <button class="opacity-0 group-hover:opacity-100 p-1 hover:bg-accent rounded">
                                                <MoreHorizontal class="h-4 w-4" />
                                            </button>
                                        </DropdownMenuTrigger>
                                        <DropdownMenuContent align="end">
                                            <DropdownMenuItem @click.stop="openEditList(list)">
                                                <Pencil class="h-3.5 w-3.5 mr-2" /> Edit
                                            </DropdownMenuItem>
                                            <DropdownMenuItem class="text-destructive" @click.stop="deleteList(list)">
                                                <Trash2 class="h-3.5 w-3.5 mr-2" /> Delete
                                            </DropdownMenuItem>
                                        </DropdownMenuContent>
                                    </DropdownMenu>
                                </div>
                            </CardHeader>
                            <CardContent>
                                <p v-if="list.description" class="text-sm text-muted-foreground mb-3 line-clamp-2">
                                    {{ list.description }}
                                </p>
                                <div class="flex items-center gap-2 text-sm text-muted-foreground">
                                    <Check class="h-3.5 w-3.5" />
                                    <span>{{ list.completed_items_count }}/{{ list.todo_items_count }} done</span>
                                </div>
                                <div
                                    v-if="list.todo_items_count > 0"
                                    class="mt-2 h-1.5 bg-muted rounded-full overflow-hidden"
                                >
                                    <div
                                        class="h-full bg-primary rounded-full transition-all"
                                        :style="{ width: `${(list.completed_items_count / list.todo_items_count) * 100}%` }"
                                    />
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                    <div v-if="selectedFolder.todo_lists.length === 0" class="flex-1 flex items-center justify-center py-20">
                        <div class="text-center text-muted-foreground">
                            <ListTodo class="h-12 w-12 mx-auto mb-3 opacity-30" />
                            <p class="text-lg">No lists in this folder</p>
                            <Button variant="outline" class="mt-3" @click="openCreateList">
                                <Plus class="h-4 w-4 mr-1" /> Create a list
                            </Button>
                        </div>
                    </div>
                </ScrollArea>
            </template>

            <!-- List selected: show items -->
            <template v-else>
                <div class="p-6 border-b border-border">
                    <div class="flex items-center gap-2 text-sm text-muted-foreground mb-2">
                        <button class="hover:text-foreground transition-colors" @click="goBack">Folders</button>
                        <ChevronRight class="h-3.5 w-3.5" />
                        <button class="hover:text-foreground transition-colors" @click="selectFolder(selectedList.folder!.id)">
                            {{ selectedList.folder!.name }}
                        </button>
                        <ChevronRight class="h-3.5 w-3.5" />
                        <span class="text-foreground">{{ selectedList.name }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-semibold">{{ selectedList.name }}</h2>
                            <p v-if="selectedList.description" class="text-sm text-muted-foreground mt-1">
                                {{ selectedList.description }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <Badge variant="secondary">
                                {{ selectedList.completed_items_count }}/{{ selectedList.todo_items_count }} done
                            </Badge>
                            <Button variant="ghost" size="icon" @click="selectFolder(selectedList.folder!.id)">
                                <ArrowLeft class="h-4 w-4" />
                            </Button>
                        </div>
                    </div>
                </div>

                <div class="p-6 border-b border-border">
                    <form @submit.prevent="addItem" class="flex gap-2" data-add-item>
                        <Input
                            v-model="newItemTitle"
                            placeholder="Add a new item..."
                            class="flex-1"
                        />
                        <select
                            v-model="newItemPriority"
                            class="h-9 rounded-md border border-input bg-background px-3 text-sm"
                        >
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                        <Button type="submit" :disabled="!newItemTitle.trim()">
                            <Plus class="h-4 w-4 mr-1" /> Add
                        </Button>
                    </form>
                </div>

                <ScrollArea class="flex-1">
                    <div class="p-4">
                        <div
                            v-for="item in selectedList.todo_items"
                            :key="item.id"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-md hover:bg-accent/50 group transition-colors"
                            :class="{ 'opacity-50': item.is_completed }"
                            :data-item-id="item.id"
                        >
                            <Checkbox
                                :checked="item.is_completed"
                                @update:checked="toggleItem(item)"
                            />
                            <div class="flex-1 min-w-0">
                                <span
                                    class="text-sm"
                                    :class="{ 'line-through text-muted-foreground': item.is_completed }"
                                >
                                    {{ item.title }}
                                </span>
                                <div v-if="item.notes" class="text-xs text-muted-foreground mt-0.5 truncate">
                                    {{ item.notes }}
                                </div>
                            </div>
                            <Badge
                                v-if="item.due_date"
                                variant="outline"
                                class="text-xs shrink-0"
                            >
                                {{ new Date(item.due_date).toLocaleDateString() }}
                            </Badge>
                            <Badge
                                :class="priorityColors[item.priority]"
                                class="text-xs shrink-0"
                            >
                                {{ item.priority }}
                            </Badge>
                            <div class="opacity-0 group-hover:opacity-100 flex items-center gap-1">
                                <button
                                    class="p-1 hover:bg-accent rounded"
                                    @click="openEditItem(item)"
                                >
                                    <Pencil class="h-3.5 w-3.5" />
                                </button>
                                <button
                                    class="p-1 hover:bg-accent rounded text-destructive"
                                    @click="deleteItem(item)"
                                >
                                    <Trash2 class="h-3.5 w-3.5" />
                                </button>
                            </div>
                        </div>

                        <div v-if="selectedList.todo_items.length === 0" class="text-center py-12 text-muted-foreground">
                            <Check class="h-12 w-12 mx-auto mb-3 opacity-30" />
                            <p>No items yet. Add one above.</p>
                        </div>
                    </div>
                </ScrollArea>
            </template>
        </div>

        <!-- Folder Create/Edit Dialog -->
        <Dialog v-model:open="showFolderDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ editingFolder ? 'Edit Folder' : 'New Folder' }}</DialogTitle>
                    <DialogDescription>
                        {{ editingFolder ? 'Update the folder details.' : 'Create a new folder to organize your lists.' }}
                    </DialogDescription>
                </DialogHeader>
                <form @submit.prevent="submitFolder" class="space-y-4">
                    <div>
                        <label class="text-sm font-medium">Name</label>
                        <Input v-model="folderForm.name" placeholder="Folder name" class="mt-1" />
                        <p v-if="folderForm.errors.name" class="text-sm text-destructive mt-1">{{ folderForm.errors.name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Color</label>
                        <div class="flex gap-2 mt-2">
                            <button
                                v-for="color in folderColors"
                                :key="color"
                                type="button"
                                class="w-7 h-7 rounded-full border-2 transition-all"
                                :class="folderForm.color === color ? 'border-foreground scale-110' : 'border-transparent'"
                                :style="{ backgroundColor: color }"
                                @click="folderForm.color = color"
                            />
                        </div>
                    </div>
                    <DialogFooter>
                        <Button type="submit" :disabled="folderForm.processing">
                            {{ editingFolder ? 'Save' : 'Create' }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <!-- List Create/Edit Dialog -->
        <Dialog v-model:open="showListDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ editingList ? 'Edit List' : 'New List' }}</DialogTitle>
                    <DialogDescription>
                        {{ editingList ? 'Update the list details.' : 'Create a new todo list.' }}
                    </DialogDescription>
                </DialogHeader>
                <form @submit.prevent="submitList" class="space-y-4">
                    <div>
                        <label class="text-sm font-medium">Name</label>
                        <Input v-model="listForm.name" placeholder="List name" class="mt-1" />
                        <p v-if="listForm.errors.name" class="text-sm text-destructive mt-1">{{ listForm.errors.name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Description (optional)</label>
                        <Textarea v-model="listForm.description" placeholder="Describe this list..." class="mt-1" />
                    </div>
                    <DialogFooter>
                        <Button type="submit" :disabled="listForm.processing">
                            {{ editingList ? 'Save' : 'Create' }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <!-- Item Edit Dialog -->
        <Dialog v-model:open="showItemDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Edit Item</DialogTitle>
                    <DialogDescription>Update the item details.</DialogDescription>
                </DialogHeader>
                <form @submit.prevent="submitItem" class="space-y-4">
                    <div>
                        <label class="text-sm font-medium">Title</label>
                        <Input v-model="itemForm.title" placeholder="Item title" class="mt-1" />
                    </div>
                    <div>
                        <label class="text-sm font-medium">Notes (optional)</label>
                        <Textarea v-model="itemForm.notes" placeholder="Add notes..." class="mt-1" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium">Priority</label>
                            <select
                                v-model="itemForm.priority"
                                class="mt-1 w-full h-9 rounded-md border border-input bg-background px-3 text-sm"
                            >
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-sm font-medium">Due Date</label>
                            <Input v-model="itemForm.due_date" type="date" class="mt-1" />
                        </div>
                    </div>
                    <DialogFooter>
                        <Button type="submit" :disabled="itemForm.processing">Save</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
