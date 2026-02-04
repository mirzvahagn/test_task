import { TestBed } from '@angular/core/testing';
import { HttpClientTestingModule, HttpTestingController } from '@angular/common/http/testing';
import { TaskService } from './task.service';
import { Task } from './task.model';

describe('TaskService', () => {
  let service: TaskService;
  let httpMock: HttpTestingController;
  const baseUrl = 'http://localhost:3000/tasks';

  const mockTasks: Task[] = [
    { id: 1, title: 'Task 1', status: 'to_do', created_at: new Date(), updated_at: new Date() },
    { id: 2, title: 'Task 2', status: 'done', created_at: new Date(), updated_at: new Date() }
  ];

  beforeEach(() => {
    TestBed.configureTestingModule({
      imports: [HttpClientTestingModule],
      providers: [TaskService]
    });
    service = TestBed.inject(TaskService);
    httpMock = TestBed.inject(HttpTestingController);

    const req = httpMock.expectOne(baseUrl);
    expect(req.request.method).toBe('GET');
    req.flush(mockTasks);
  });

  afterEach(() => {
    httpMock.verify();
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });

  it('should load tasks and update signals', () => {
    service.loadTasks();
    const req = httpMock.expectOne(baseUrl);
    expect(req.request.method).toBe('GET');
    req.flush(mockTasks);

    expect(service.tasks()).toEqual(mockTasks);
    expect(service.isLoader()).toBeFalse();
  });

  it('should add a task and reload tasks', () => {
    const newTask = { title: 'New Task', status: 'to_do' as const };
    const savedTask: Task = { ...newTask, id: 3, created_at: new Date(), updated_at: new Date() };

    service.addTask(newTask).subscribe(task => {
      expect(task).toEqual(savedTask);
    });

    const postReq = httpMock.expectOne(baseUrl);
    expect(postReq.request.method).toBe('POST');
    expect(postReq.request.body.title).toEqual(newTask.title);
    postReq.flush(savedTask);

    // reloadTasks is called after addTask
    const getReq = httpMock.expectOne(baseUrl);
    expect(getReq.request.method).toBe('GET');
    getReq.flush([...mockTasks, savedTask]);

    expect(service.isLoader()).toBeFalse();
  });

  it('should update a task and reload tasks', () => {
    const updatedData: Partial<Task> = { title: 'Updated Title' };
    const taskId = 1;

    service.updateTask(updatedData, taskId).subscribe();

    const putReq = httpMock.expectOne(`${baseUrl}/${taskId}`);
    expect(putReq.request.method).toBe('PUT');
    putReq.flush({ ...mockTasks[0], ...updatedData });

    const getReq = httpMock.expectOne(baseUrl);
    expect(getReq.request.method).toBe('GET');
    getReq.flush(mockTasks);
  });

  it('should delete a task and reload tasks', () => {
    const taskId = 1;

    service.deleteTask(taskId).subscribe();

    const deleteReq = httpMock.expectOne(`${baseUrl}/${taskId}`);
    expect(deleteReq.request.method).toBe('DELETE');
    deleteReq.flush({});

    const getReq = httpMock.expectOne(baseUrl);
    expect(getReq.request.method).toBe('GET');
    getReq.flush([]);
  });
});
