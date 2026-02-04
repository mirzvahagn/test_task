import { ComponentFixture, TestBed } from '@angular/core/testing';
import { TaskFormComponent } from './task-form.component';
import { TaskService } from '../../task.service';
import { Router, ActivatedRoute } from '@angular/router';
import { ReactiveFormsModule, FormBuilder } from '@angular/forms';
import { of } from 'rxjs';
import { signal } from '@angular/core';

describe('TaskFormComponent', () => {
  let component: TaskFormComponent;
  let fixture: ComponentFixture<TaskFormComponent>;
  let taskServiceMock: any;
  let routerMock: any;
  let activatedRouteMock: any;

  beforeEach(async () => {
    taskServiceMock = {
      isLoader: signal(false),
      addTask: jasmine.createSpy('addTask').and.returnValue(of({})),
      updateTask: jasmine.createSpy('updateTask').and.returnValue(of({}))
    };

    routerMock = {
      navigate: jasmine.createSpy('navigate')
    };

    activatedRouteMock = {
      snapshot: {
        params: {}
      }
    };


    await TestBed.configureTestingModule({
      imports: [ReactiveFormsModule, TaskFormComponent],
      providers: [
        { provide: TaskService, useValue: taskServiceMock },
        { provide: Router, useValue: routerMock },
        { provide: ActivatedRoute, useValue: activatedRouteMock },
        FormBuilder
      ]
    }).compileComponents();

    fixture = TestBed.createComponent(TaskFormComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });

  it('should initialize the form with default values', () => {
    expect(component.form.value).toEqual({
      title: '',
      status: 'to_do'
    });
    expect(component.isEdit()).toBeFalse();
  });

  it('should mark form as invalid if title is missing', () => {
    component.form.patchValue({ title: '' });
    component.submit();
    expect(component.form.invalid).toBeTrue();
    expect(taskServiceMock.addTask).not.toHaveBeenCalled();
  });

  it('should call addTask and navigate when form is valid (create mode)', () => {
    const taskData = { title: 'Test Task', status: 'to_do' };
    component.form.patchValue(taskData);

    component.submit();

    expect(taskServiceMock.addTask).toHaveBeenCalledWith(taskData);
    expect(routerMock.navigate).toHaveBeenCalledWith(['/']);
  });

  it('should navigate to home on cancel', () => {
    component.cancel();
    expect(routerMock.navigate).toHaveBeenCalledWith(['/']);
  });

  describe('Edit Mode', () => {
    const mockTask = { id: 1, title: 'Existing Task', status: 'done' };

    beforeEach(() => {
      activatedRouteMock.snapshot.params['id'] = '1';
      Object.defineProperty(window, 'history', {
        value: {
            state: { data: mockTask }
        },
        writable: true
      });

      fixture = TestBed.createComponent(TaskFormComponent);
      component = fixture.componentInstance;
      fixture.detectChanges();
    });

    it('should initialize form with existing task data', () => {
      expect(component.isEdit()).toBeTrue();
      expect(component.form.value).toEqual({
        title: mockTask.title,
        status: mockTask.status
      });
    });

    it('should call updateTask and navigate on submit', () => {
      const updatedData = { title: 'Updated Task', status: 'to_do' };
      component.form.patchValue(updatedData);

      component.submit();

      expect(taskServiceMock.updateTask).toHaveBeenCalledWith({
        title: updatedData.title,
        status: updatedData.status
      }, mockTask.id);
      expect(routerMock.navigate).toHaveBeenCalledWith(['/']);
    });
  });
});
