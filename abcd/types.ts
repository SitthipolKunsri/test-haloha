
export type Role = 'user' | 'admin';

export interface User {
  id: string;
  username: string;
  password?: string;
  fullName: string;
  role: Role;
}

export interface Book {
  id: string;
  title: string;
  author: string;
  category: string;
  status: 'available' | 'borrowed';
  imageUrl: string;
  description: string;
}

export interface BorrowRecord {
  id: string;
  userId: string;
  bookId: string;
  borrowDate: string;
  returnDate?: string;
  status: 'active' | 'returned';
}

export interface AppState {
  users: User[];
  books: Book[];
  records: BorrowRecord[];
}
