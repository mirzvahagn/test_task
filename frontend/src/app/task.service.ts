import { Injectable, signal } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Task, TaskListResponse, TaskResponse } from './task.model';
import { tap, map, debounceTime, distinctUntilChanged, switchMap } from 'rxjs/operators';
import { Subject } from 'rxjs';

@Injectable({ providedIn: 'root' })
export class TaskService {
  private baseUrl = 'http://localhost:8080/api/tasks';
  tasks = signal<Task[]>([]);
  currentPage = signal<number>(1);
  totalPages = signal<number>(1);
  totalItems = signal<number>(0);
  itemsPerPage = signal<number>(10);
  isLoader = signal<boolean>(false);
  searchTerm = signal<string>('');
  
  private searchSubject = new Subject<string>();

  constructor(private http: HttpClient) {
    this.searchSubject.pipe(
      debounceTime(500),
      distinctUntilChanged(),
      tap(() => this.isLoader.set(true)),
      switchMap(term => {
        this.searchTerm.set(term);
        return this.http.get<TaskListResponse>(`${this.baseUrl}?page=1&limit=10&search=${term}`);
      })
    ).subscribe({
      next: response => {
        this.tasks.set(response.data);
        this.currentPage.set(response.meta.currentPage);
        this.totalPages.set(response.meta.totalPages);
        this.totalItems.set(response.meta.totalItems);
        this.itemsPerPage.set(response.meta.itemsPerPage);
        this.isLoader.set(false);
      },
      error: (err) => {
        this.isLoader.set(false);
        const errorMsg = err?.error?.error?.message || 'Something went wrong!';
        alert(errorMsg);
      }
    });
    
    this.loadTasks();
  }

  search(term: string) {
    this.searchSubject.next(term);
  }

  loadTasks(page: number = 1, limit: number = 10) {
    this.isLoader.set(true);
    const search = this.searchTerm();
    const url = search 
      ? `${this.baseUrl}?page=${page}&limit=${limit}&search=${search}`
      : `${this.baseUrl}?page=${page}&limit=${limit}`;
    
    this.http.get<TaskListResponse>(url).subscribe({
      next: response => {
        this.tasks.set(response.data);
        this.currentPage.set(response.meta.currentPage);
        this.totalPages.set(response.meta.totalPages);
        this.totalItems.set(response.meta.totalItems);
        this.itemsPerPage.set(response.meta.itemsPerPage);
      },
      complete: () => this.isLoader.set(false),
      error: (err) => {
        this.isLoader.set(false);
        const errorMsg = err?.error?.error?.message || 'Something went wrong!';
        alert(errorMsg);
      }
    });
  }

  addTask(task: Omit<Task, 'id' | 'createdAt' | 'updatedAt'>) {
    this.isLoader.set(true);
    return this.http.post<TaskResponse>(this.baseUrl, task).pipe(
      tap(() => {
        this.loadTasks();
        this.isLoader.set(false);
      })
    );
  }

  updateTask(updatedD: Partial<Task>, id: string) {
    this.isLoader.set(true);
    return this.http.put<TaskResponse>(`${this.baseUrl}/${id}`, updatedD).pipe(
      tap(() => {
        this.loadTasks();
        this.isLoader.set(false);
      })
    );
  }

  deleteTask(id: string) {
    this.isLoader.set(true);
    return this.http.delete(`${this.baseUrl}/${id}`).pipe(
      tap(() => {
        this.loadTasks();
        this.isLoader.set(false);
      })
    );
  }
}
