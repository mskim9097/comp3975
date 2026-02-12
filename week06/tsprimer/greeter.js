"use strict";
Object.defineProperty(exports, "__esModule", { value: true });
function greeter(person) {
    return "Hello, " + person;
}
var user = { firstName: "Jane", lastName: "Doe" };
console.log(greeter(user.firstName + " " + user.lastName));
