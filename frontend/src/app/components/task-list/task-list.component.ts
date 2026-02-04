import {Component, computed, inject, signal} from '@angular/core';
import { TaskService } from '../../task.service';
import { Router } from '@angular/router';
import { CommonModule } from '@angular/common';
import {Task} from '../../task.model';

@Component({
  selector: 'app-task-list',
  standalone: true,
  imports: [CommonModule],
  templateUrl: 'task-list.component.html',
  styleUrls: ['./task-list.component.scss']
})
export class TaskListComponent {
  taskService = inject(TaskService);
  router = inject(Router);

  isLoader = computed(() => this.taskService.isLoader());
  tasks = computed(() => this.taskService.tasks());
  currentPage = computed(() => this.taskService.currentPage());
  totalPages = computed(() => this.taskService.totalPages());
  totalItems = computed(() => this.taskService.totalItems());
  searchTerm = computed(() => this.taskService.searchTerm());

  onSearchChange(event: Event) {
    const value = (event.target as HTMLInputElement).value;
    this.taskService.search(value);
  }

  loadPage(page: number) {
    this.taskService.loadTasks(page);
  }

  nextPage() {
    if (this.currentPage() < this.totalPages()) {
      this.loadPage(this.currentPage() + 1);
    }
  }

  prevPage() {
    if (this.currentPage() > 1) {
      this.loadPage(this.currentPage() - 1);
    }
  }

  createTask() {
    this.router.navigate(['/create']);
  }

  editTask(task: Task) {
    this.router.navigate(['/edit', task.id], {state: {data: task}});
  }

  deleteTask(id: string) {
    this.taskService.isLoader.set(true);
    if (confirm('Are you sure you want to delete this task?')) {
      this.taskService.deleteTask(id).subscribe({
      next: value=> this.taskService.isLoader.set(false),
      error: (err)=> {
        this.taskService.isLoader.set(false);
        const errorMsg = err?.error?.error?.message || 'Something went wrong!';
        alert(errorMsg);
      }
    });
    } else {
      this.taskService.isLoader.set(false);
    }
  }
}
