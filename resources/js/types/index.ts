export interface Folder {
    id: number
    name: string
    color: string
    sort_order: number
    todo_lists: TodoList[]
    todo_lists_count: number
    todo_items_count: number
    created_at: string
    updated_at: string
}

export interface TodoList {
    id: number
    folder_id: number
    name: string
    description: string | null
    sort_order: number
    folder?: Folder
    todo_items: TodoItem[]
    todo_items_count: number
    completed_items_count: number
    created_at: string
    updated_at: string
}

export interface TodoItem {
    id: number
    todo_list_id: number
    title: string
    notes: string | null
    is_completed: boolean
    completed_at: string | null
    due_date: string | null
    priority: 'low' | 'medium' | 'high'
    sort_order: number
    todo_list?: TodoList
    created_at: string
    updated_at: string
}
