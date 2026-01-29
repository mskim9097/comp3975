import mongoose from 'mongoose';
export declare const StudentSchema: mongoose.Schema<any, mongoose.Model<any, any, any, any, any, any, any>, {}, {}, {}, {}, mongoose.DefaultSchemaOptions, {
    FirstName: string;
    LastName: string;
    School: string;
    StartDate: NativeDate;
}, mongoose.Document<unknown, {}, {
    FirstName: string;
    LastName: string;
    School: string;
    StartDate: NativeDate;
}, {
    id: string;
}, mongoose.ResolveSchemaOptions<mongoose.DefaultSchemaOptions>> & Omit<{
    FirstName: string;
    LastName: string;
    School: string;
    StartDate: NativeDate;
} & {
    _id: mongoose.Types.ObjectId;
} & {
    __v: number;
}, "id"> & {
    id: string;
}, {
    [path: string]: mongoose.SchemaDefinitionProperty<undefined, any, any>;
} | {
    [x: string]: mongoose.SchemaDefinitionProperty<any, any, mongoose.Document<unknown, {}, {
        FirstName: string;
        LastName: string;
        School: string;
        StartDate: NativeDate;
    }, {
        id: string;
    }, mongoose.ResolveSchemaOptions<mongoose.DefaultSchemaOptions>> & Omit<{
        FirstName: string;
        LastName: string;
        School: string;
        StartDate: NativeDate;
    } & {
        _id: mongoose.Types.ObjectId;
    } & {
        __v: number;
    }, "id"> & {
        id: string;
    }> | undefined;
}, {
    FirstName: string;
    LastName: string;
    School: string;
    StartDate: NativeDate;
} & {
    _id: mongoose.Types.ObjectId;
} & {
    __v: number;
}>;
//# sourceMappingURL=student.d.ts.map