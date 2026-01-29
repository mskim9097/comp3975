import { Request, Response } from 'express';
export declare class StudentController {
    addNewStudent(req: Request, res: Response): void;
    getStudents(req: Request, res: Response): Promise<void>;
    getStudentById(req: Request, res: Response): Promise<Response<any, Record<string, any>> | undefined>;
    updateStudent(req: Request, res: Response): void;
    deleteStudent(req: Request, res: Response): Promise<Response<any, Record<string, any>> | undefined>;
    generateDummyData(req: Request, res: Response): Promise<void>;
}
//# sourceMappingURL=studentController.d.ts.map