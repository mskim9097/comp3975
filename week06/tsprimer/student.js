"use strict";
Object.defineProperty(exports, "__esModule", { value: true });
exports.Student = void 0;
var Student = /** @class */ (function () {
    function Student(firstName, middleInitial, lastName) {
        var _this = this;
        this.firstName = firstName;
        this.middleInitial = middleInitial;
        this.lastName = lastName;
        this.getFullName = function () {
            return "".concat(_this.firstName, " ").concat(_this.middleInitial, " ").concat(_this.lastName);
        };
    }
    return Student;
}());
exports.Student = Student;
