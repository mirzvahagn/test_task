import {Component, computed, inject, signal} from '@angular/core';
import {TaskService} from '../../task.service';
import {ActivatedRoute, Router} from '@angular/router';
import {CommonModule} from '@angular/common';
import {FormBuilder, FormGroup, FormsModule, ReactiveFormsModule, Validators} from '@angular/forms';
import {Task} from '../../task.model';

@Component({
  selector: 'app-task-form',
  standalone: true,
  imports: [CommonModule, FormsModule, ReactiveFormsModule],
  templateUrl: './task-form.component.html',
  styleUrls: ['./task-form.component.scss']
})
export class TaskFormComponent {
  taskService = inject(TaskService);
  router = inject(Router);
  route = inject(ActivatedRoute);
  fb = inject(FormBuilder);
  isLoader = computed(() => this.taskService.isLoader());

  form: FormGroup = this.fb.group({
    title: ['', Validators.required],
    status: ['pending', Validators.required]
  });
  updatedTask = signal<Task | null>(null);
  isEdit = signal(false);

  constructor() {
    const id = this.route.snapshot.params['id'];
    if (id && history.state.data) {
      const data = history.state.data;
      this.isEdit.set(true);
      this.updatedTask.set(data);
      this.form.patchValue({
        title: data.title,
        status: data.status
      });
    }
  }

  submit() {
    this.form.get('title')?.markAllAsTouched();
    if (this.form.invalid) return;
    this.taskService.isLoader.set(true);
    const formValue = this.form.value;

    if (this.isEdit()) {
      const id = this.updatedTask()!.id;
      this.taskService.updateTask({
        title: formValue.title,
        status: formValue.status,
      }, id).subscribe({
        next: value => {
          this.taskService.isLoader.set(false);
          this.router.navigate(['/'])
        },
        error: (err) => {
          this.taskService.isLoader.set(false);
          const errorMsg = err?.error?.error?.message || err?.error?.errors?.title || 'Something went wrong!';
          alert(errorMsg);
        }
      });
    } else {
      this.taskService.addTask(formValue).subscribe({
        next: value => {
            this.taskService.isLoader.set(false);
            this.router.navigate(['/'])
        },
        error: (err) => {
          this.taskService.isLoader.set(false);
          const errorMsg = err?.error?.error?.message || err?.error?.errors?.title || 'Something went wrong!';
          alert(errorMsg);
        }
      });
    }
  }

  cancel() {
    this.router.navigate(['/']);
  }
}
