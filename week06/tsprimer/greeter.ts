import { Person } from "./person";

function greeter(person: string) : string {
    return "Hello, " + person;
}

var user: Person = { firstName: "Jane", lastName: "Doe" };
console.log(greeter(user.firstName + " " + user.lastName));