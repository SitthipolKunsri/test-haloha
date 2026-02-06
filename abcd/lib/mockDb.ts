
import { AppState, User, Book, BorrowRecord } from '../types';

const DB_KEY = 'library_go_db';

const initialBooks: Book[] = [
  { id: '1', title: 'The Great Gatsby', author: 'F. Scott Fitzgerald', category: 'Classic', status: 'available', imageUrl: 'https://picsum.photos/seed/gatsby/400/600', description: 'A story of wealth, love, and tragedy in the Jazz Age.' },
  { id: '2', title: 'To Kill a Mockingbird', author: 'Harper Lee', category: 'Fiction', status: 'available', imageUrl: 'https://picsum.photos/seed/mocking/400/600', description: 'Compassion and justice in a small Southern town.' },
  { id: '3', title: '1984', author: 'George Orwell', category: 'Dystopian', status: 'available', imageUrl: 'https://picsum.photos/seed/1984/400/600', description: 'A chilling vision of a totalitarian future.' },
  { id: '4', title: 'Modern React Design', author: 'Jane Doe', category: 'Tech', status: 'available', imageUrl: 'https://picsum.photos/seed/react/400/600', description: 'Mastering frontend architecture with React.' },
];

const initialUsers: User[] = [
  { id: 'admin-1', username: 'admin', password: 'admin', fullName: 'System Administrator', role: 'admin' },
  { id: 'user-1', username: 'user', password: 'password', fullName: 'John Doe', role: 'user' },
];

export const getDb = (): AppState => {
  const data = localStorage.getItem(DB_KEY);
  if (!data) {
    const initialState: AppState = { users: initialUsers, books: initialBooks, records: [] };
    saveDb(initialState);
    return initialState;
  }
  return JSON.parse(data);
};

export const saveDb = (state: AppState) => {
  localStorage.setItem(DB_KEY, JSON.stringify(state));
};

export const updateBookStatus = (bookId: string, status: 'available' | 'borrowed') => {
  const db = getDb();
  db.books = db.books.map(b => b.id === bookId ? { ...b, status } : b);
  saveDb(db);
};

export const addRecord = (record: BorrowRecord) => {
  const db = getDb();
  db.records.push(record);
  saveDb(db);
};

export const returnBookInDb = (recordId: string) => {
  const db = getDb();
  const record = db.records.find(r => r.id === recordId);
  if (record) {
    record.status = 'returned';
    record.returnDate = new Date().toISOString();
    const book = db.books.find(b => b.id === record.bookId);
    if (book) book.status = 'available';
    saveDb(db);
  }
};
