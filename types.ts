
export enum UserRole {
  ADMIN = 'admin',
  LIBRARIAN = 'librarian',
  READER = 'reader'
}

export interface User {
  id: string;
  username: string;
  email: string;
  role: UserRole;
  avatar?: string;
}

export interface Book {
  id: string;
  title: string;
  author: string;
  isbn: string;
  category: string;
  format: string;
  section: string;
  classificationCode: string;
  quantity: number;
  available: number;
  description: string;
  coverImage: string;
}

export interface Project {
  id: string;
  title: string;
  studentName: string;
  department: string;
  year: number;
  filePath?: string;
}

export interface Borrowing {
  id: string;
  userId: string;
  bookId: string;
  borrowDate: string;
  returnDate: string | null;
  status: 'borrowed' | 'returned' | 'overdue';
}
