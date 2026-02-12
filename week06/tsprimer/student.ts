export class Student {

    constructor(
        private firstName: string, 
        private middleInitial: string, 
        private lastName: string) {
    }

    public getFullName = (): string => {
        return `${this.firstName} ${this.middleInitial} ${this.lastName}`;
    };
}
