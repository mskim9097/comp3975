"use strict";
var __createBinding = (this && this.__createBinding) || (Object.create ? (function(o, m, k, k2) {
    if (k2 === undefined) k2 = k;
    var desc = Object.getOwnPropertyDescriptor(m, k);
    if (!desc || ("get" in desc ? !m.__esModule : desc.writable || desc.configurable)) {
      desc = { enumerable: true, get: function() { return m[k]; } };
    }
    Object.defineProperty(o, k2, desc);
}) : (function(o, m, k, k2) {
    if (k2 === undefined) k2 = k;
    o[k2] = m[k];
}));
var __setModuleDefault = (this && this.__setModuleDefault) || (Object.create ? (function(o, v) {
    Object.defineProperty(o, "default", { enumerable: true, value: v });
}) : function(o, v) {
    o["default"] = v;
});
var __importStar = (this && this.__importStar) || (function () {
    var ownKeys = function(o) {
        ownKeys = Object.getOwnPropertyNames || function (o) {
            var ar = [];
            for (var k in o) if (Object.prototype.hasOwnProperty.call(o, k)) ar[ar.length] = k;
            return ar;
        };
        return ownKeys(o);
    };
    return function (mod) {
        if (mod && mod.__esModule) return mod;
        var result = {};
        if (mod != null) for (var k = ownKeys(mod), i = 0; i < k.length; i++) if (k[i] !== "default") __createBinding(result, mod, k[i]);
        __setModuleDefault(result, mod);
        return result;
    };
})();
Object.defineProperty(exports, "__esModule", { value: true });
exports.StudentController = void 0;
// /app/controllers/studentController.ts
const mongoose = __importStar(require("mongoose"));
const student_1 = require("../models/student");
const StudentMongooseModel = mongoose.model('Student', student_1.StudentSchema);
class StudentController {
    addNewStudent(req, res) {
        let newStudent = new StudentMongooseModel(req.body);
        newStudent.save()
            .then((data) => res.json(data))
            .catch((err) => res.status(500).send(err));
    }
    async getStudents(req, res) {
        try {
            const data = await StudentMongooseModel.find({});
            res.json(data);
        }
        catch (err) {
            res.status(500).send(err);
        }
    }
    async getStudentById(req, res) {
        try {
            const data = await StudentMongooseModel.findById(req.params.studentId);
            if (!data) {
                return res.status(404).send({ message: 'Student not found' });
            }
            res.json(data);
        }
        catch (err) {
            res.status(500).send(err);
        }
    }
    updateStudent(req, res) {
        StudentMongooseModel.findOneAndUpdate({ _id: req.params.studentId }, req.body, { new: true })
            .then((data) => res.json(data))
            .catch((err) => res.status(500).send(err));
    }
    async deleteStudent(req, res) {
        try {
            const data = await StudentMongooseModel.findByIdAndDelete(req.params.studentId);
            if (!data) {
                return res.status(404).send({ message: 'Student not found' });
            }
            res.json({ message: 'Successfully deleted student!' });
        }
        catch (err) {
            res.status(500).send(err);
        }
    }
    async generateDummyData(req, res) {
        const data = [
            {
                "FirstName": "Sally",
                "LastName": "Baker",
                "School": "Mining",
                "StartDate": new Date("2012-02-20T08:30:00")
            }, {
                "FirstName": "Jason",
                "LastName": "Plumber",
                "School": "Engineering",
                "StartDate": new Date("2018-03-17T17:32:00")
            }, {
                "FirstName": "Sue",
                "LastName": "Gardner",
                "School": "Political Science",
                "StartDate": new Date("2014-06-20T08:30:00")
            }, {
                "FirstName": "Linda",
                "LastName": "Farmer",
                "School": "Agriculture",
                "StartDate": new Date("2014-06-20T08:30:00")
            }, {
                "FirstName": "Fred",
                "LastName": "Fisher",
                "School": "Environmental Sciences",
                "StartDate": new Date("2017-10-16T17:32:00")
            }
        ];
        try {
            const count = await StudentMongooseModel.countDocuments();
            if (count === 0) {
                await StudentMongooseModel.insertMany(data);
                res.json({ message: 'Successfully inserted student data!' });
            }
            else {
                res.json({ message: 'Collection is not empty, no data inserted.' });
            }
        }
        catch (error) {
            res.status(500).send(error);
        }
    }
}
exports.StudentController = StudentController;
//# sourceMappingURL=studentController.js.map