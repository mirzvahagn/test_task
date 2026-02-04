export interface Task {
  id: string;
  title: string;
  status: 'done' | 'in_progress' | 'pending';
  createdAt: string;
  updatedAt: string;
}

export interface TaskResponse {
  data: Task;
}

export interface TaskListResponse {
  data: Task[];
  meta: {
    currentPage: number;
    itemsPerPage: number;
    totalItems: number;
    totalPages: number;
  };
}
