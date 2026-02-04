import { ComponentFixture, TestBed } from '@angular/core/testing';
import { TaskListComponent } from './task-list.component';
import { TaskService } from '../../task.service';
import { Router } from '@angular/router';
import { signal, computed } from '@angular/core';
import { of } from 'rxjs';
import { Task } from '../../task.model';

describe('TaskListComponent', () => {
  let component: TaskListComponent;
  let fixture: ComponentFixture<TaskListComponent>;
  let taskServiceMock: any;
  let routerMock: any;

  const mockTasks: Task[] = [
    { id: 1, title: 'Task 1', status: 'to_do', created_at: new Date(), updated_at: new Date() },
    { id: 2, title: 'Task 2', status: 'done', created_at: new Date(), updated_at: new Date() }
  ];

  beforeEach(async () => {
    taskServiceMock = {
      isLoader: signal(false),
      tasks: signal(mockTasks),
      deleteTask: jasmine.createSpy('deleteTask').and.returnValue(of({}))
    };

    routerMock = {
      navigate: jasmine.createSpy('navigate')
    };

    await TestBed.configureTestingModule({
      imports: [TaskListComponent],
      providers: [
        { provide: TaskService, useValue: taskServiceMock },
        { provide: Router, useValue: routerMock }
      ]
    }).compileComponents();

    fixture = TestBed.createComponent(TaskListComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });

  it('should display tasks from TaskService', () => {
    expect(component.tasks()).toEqual(mockTasks);
  });

  it('should navigate to create task page', () => {
    component.createTask();
    expect(routerMock.navigate).toHaveBeenCalledWith(['/create']);
  });

  it('should navigate to edit task page with task data', () => {
    const task = mockTasks[0];
    component.editTask(task);
    expect(routerMock.navigate).toHaveBeenCalledWith(['/edit', task.id], { state: { data: task } });
  });

  describe('deleteTask', () => {
    it('should call deleteTask on service when confirmed', () => {
      spyOn(window, 'confirm').and.returnValue(true);
      const taskId = 1;

      component.deleteTask(taskId);

      expect(taskServiceMock.deleteTask).toHaveBeenCalledWith(taskId);
      expect(taskServiceMock.isLoader()).toBeFalse();
    });

    it('should not call deleteTask on service when cancelled', () => {
      spyOn(window, 'confirm').and.returnValue(false);
      const taskId = 1;

      component.deleteTask(taskId);

      expect(taskServiceMock.deleteTask).not.toHaveBeenCalled();
      expect(taskServiceMock.isLoader()).toBeFalse();
    });
  });
});
