
import React, { useState, useEffect } from 'react';
import { HashRouter, Routes, Route, Navigate, useNavigate, Link } from 'react-router-dom';
import { User, Book, BorrowRecord, AppState } from './types';
import { getDb, saveDb, returnBookInDb, updateBookStatus, addRecord } from './lib/mockDb';
import { 
  Library, 
  History, 
  User as UserIcon, 
  Settings, 
  LogOut, 
  PlusCircle, 
  BookOpen, 
  RotateCcw,
  LayoutDashboard,
  Users as UsersIcon,
  Search
} from 'lucide-react';

// --- Auth Context Substitute ---
const useAuth = () => {
  const [user, setUser] = useState<User | null>(() => {
    const saved = localStorage.getItem('current_user');
    return saved ? JSON.parse(saved) : null;
  });

  const login = (u: User) => {
    setUser(u);
    localStorage.setItem('current_user', JSON.stringify(u));
  };

  const logout = () => {
    setUser(null);
    localStorage.removeItem('current_user');
  };

  return { user, login, logout };
};

// --- Components ---

const Navbar = ({ role, onLogout }: { role: string, onLogout: () => void }) => (
  <nav className="fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 px-6 py-3 flex justify-between items-center z-50 md:top-0 md:bottom-auto md:border-t-0 md:border-b">
    <Link to="/" className="flex flex-col items-center gap-1 text-slate-600 hover:text-indigo-600">
      <Library size={24} />
      <span className="text-[10px] font-medium">Books</span>
    </Link>
    {role === 'user' && (
      <Link to="/history" className="flex flex-col items-center gap-1 text-slate-600 hover:text-indigo-600">
        <History size={24} />
        <span className="text-[10px] font-medium">History</span>
      </Link>
    )}
    {role === 'admin' && (
      <>
        <Link to="/admin/dashboard" className="flex flex-col items-center gap-1 text-slate-600 hover:text-indigo-600">
          <LayoutDashboard size={24} />
          <span className="text-[10px] font-medium">Admin</span>
        </Link>
        <Link to="/admin/users" className="flex flex-col items-center gap-1 text-slate-600 hover:text-indigo-600">
          <UsersIcon size={24} />
          <span className="text-[10px] font-medium">Members</span>
        </Link>
      </>
    )}
    <button onClick={onLogout} className="flex flex-col items-center gap-1 text-rose-500 hover:text-rose-700">
      <LogOut size={24} />
      <span className="text-[10px] font-medium">Logout</span>
    </button>
  </nav>
);

// Explicitly define BookItem as a React.FC to allow 'key' prop in JSX mapping and fix TS error
const BookItem: React.FC<{ book: Book; onBorrow?: (id: string) => void }> = ({ book, onBorrow }) => (
  <div className="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
    <div className="h-48 relative overflow-hidden">
      <img src={book.imageUrl} alt={book.title} className="w-full h-full object-cover" />
      <div className={`absolute top-3 right-3 px-3 py-1 rounded-full text-xs font-bold uppercase ${
        book.status === 'available' ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600'
      }`}>
        {book.status}
      </div>
    </div>
    <div className="p-4 flex-1 flex flex-col">
      <h3 className="font-bold text-slate-800 leading-tight mb-1">{book.title}</h3>
      <p className="text-slate-500 text-sm mb-2">{book.author}</p>
      <div className="mt-auto">
        <span className="inline-block px-2 py-0.5 bg-slate-100 text-slate-500 text-[10px] rounded uppercase mb-4 tracking-wider">
          {book.category}
        </span>
        {book.status === 'available' && onBorrow && (
          <button 
            onClick={() => onBorrow(book.id)}
            className="w-full bg-indigo-600 text-white py-2 rounded-xl font-semibold hover:bg-indigo-700 transition-colors flex items-center justify-center gap-2 text-sm"
          >
            <BookOpen size={18} /> Borrow Now
          </button>
        )}
      </div>
    </div>
  </div>
);

// --- Pages ---

const Login = ({ onLogin }: { onLogin: (u: User) => void }) => {
  const [isRegister, setIsRegister] = useState(false);
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [fullName, setFullName] = useState('');
  const [error, setError] = useState('');

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const db = getDb();
    
    if (isRegister) {
      const exists = db.users.find(u => u.username === username);
      if (exists) return setError('Username already exists');
      const newUser: User = { id: Math.random().toString(36).substr(2, 9), username, password, fullName, role: 'user' };
      db.users.push(newUser);
      saveDb(db);
      onLogin(newUser);
    } else {
      const user = db.users.find(u => u.username === username && u.password === password);
      if (user) onLogin(user);
      else setError('Invalid credentials');
    }
  };

  return (
    <div className="min-h-screen bg-indigo-600 flex items-center justify-center px-6">
      <div className="bg-white w-full max-w-md rounded-3xl p-8 shadow-2xl">
        <div className="text-center mb-8">
          <div className="w-16 h-16 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <Library size={32} />
          </div>
          <h1 className="text-2xl font-bold text-slate-800">LibraryGo</h1>
          <p className="text-slate-500 text-sm">{isRegister ? 'Join our community' : 'Welcome back, bookworm!'}</p>
        </div>

        <form onSubmit={handleSubmit} className="space-y-4">
          {isRegister && (
            <div>
              <label className="block text-sm font-medium text-slate-700 mb-1">Full Name</label>
              <input 
                type="text" required 
                value={fullName} onChange={e => setFullName(e.target.value)}
                className="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all"
                placeholder="สมชาย สายลม"
              />
            </div>
          )}
          <div>
            <label className="block text-sm font-medium text-slate-700 mb-1">Username</label>
            <input 
              type="text" required
              value={username} onChange={e => setUsername(e.target.value)}
              className="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all"
              placeholder="admin or user"
            />
          </div>
          <div>
            <label className="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input 
              type="password" required
              value={password} onChange={e => setPassword(e.target.value)}
              className="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all"
              placeholder="••••••••"
            />
          </div>
          {error && <p className="text-rose-500 text-sm text-center font-medium">{error}</p>}
          <button 
            type="submit"
            className="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all active:scale-95"
          >
            {isRegister ? 'Sign Up' : 'Log In'}
          </button>
        </form>

        <div className="mt-8 text-center text-sm">
          <button 
            onClick={() => setIsRegister(!isRegister)}
            className="text-indigo-600 font-semibold hover:underline"
          >
            {isRegister ? 'Already have an account? Log In' : "Don't have an account? Sign Up"}
          </button>
        </div>
      </div>
    </div>
  );
};

const UserHome = ({ userId }: { userId: string }) => {
  const [books, setBooks] = useState<Book[]>([]);
  const [searchTerm, setSearchTerm] = useState('');
  const navigate = useNavigate();

  useEffect(() => {
    setBooks(getDb().books);
  }, []);

  const handleBorrow = (bookId: string) => {
    const db = getDb();
    const book = db.books.find(b => b.id === bookId);
    if (book && book.status === 'available') {
      const newRecord: BorrowRecord = {
        id: Math.random().toString(36).substr(2, 9),
        userId,
        bookId,
        borrowDate: new Date().toISOString(),
        status: 'active'
      };
      addRecord(newRecord);
      updateBookStatus(bookId, 'borrowed');
      setBooks(getDb().books);
      alert('Borrowed successfully!');
    }
  };

  const filteredBooks = books.filter(b => 
    b.title.toLowerCase().includes(searchTerm.toLowerCase()) || 
    b.author.toLowerCase().includes(searchTerm.toLowerCase())
  );

  return (
    <div className="pb-24 pt-8 px-6">
      <header className="mb-8">
        <h1 className="text-3xl font-extrabold text-slate-900 mb-2">Discover</h1>
        <p className="text-slate-500">Find your next favorite story.</p>
        <div className="mt-6 relative">
          <Search className="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" size={20} />
          <input 
            type="text"
            placeholder="Search books, authors..."
            value={searchTerm}
            onChange={e => setSearchTerm(e.target.value)}
            className="w-full pl-12 pr-4 py-4 bg-white rounded-2xl border-none shadow-sm text-slate-700 placeholder:text-slate-400 focus:ring-2 focus:ring-indigo-500"
          />
        </div>
      </header>

      <section>
        <h2 className="text-lg font-bold text-slate-800 mb-4">New Arrivals</h2>
        <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          {filteredBooks.map(book => (
            <BookItem key={book.id} book={book} onBorrow={handleBorrow} />
          ))}
          {filteredBooks.length === 0 && (
            <div className="col-span-full py-12 text-center text-slate-400">
              No books found matching your search.
            </div>
          )}
        </div>
      </section>
    </div>
  );
};

const UserHistory = ({ userId }: { userId: string }) => {
  const [records, setRecords] = useState<(BorrowRecord & { book?: Book })[]>([]);
  const [refresh, setRefresh] = useState(0);

  useEffect(() => {
    const db = getDb();
    const userRecords = db.records
      .filter(r => r.userId === userId)
      .map(r => ({
        ...r,
        book: db.books.find(b => b.id === r.bookId)
      }))
      .sort((a, b) => new Date(b.borrowDate).getTime() - new Date(a.borrowDate).getTime());
    setRecords(userRecords);
  }, [userId, refresh]);

  const handleReturn = (recordId: string) => {
    returnBookInDb(recordId);
    setRefresh(prev => prev + 1);
    alert('Returned successfully!');
  };

  return (
    <div className="pb-24 pt-8 px-6">
      <h1 className="text-3xl font-extrabold text-slate-900 mb-6">Your Shelf</h1>
      
      {records.length === 0 ? (
        <div className="bg-white rounded-3xl p-12 text-center flex flex-col items-center">
          <div className="w-16 h-16 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-4">
            <BookOpen size={32} />
          </div>
          <p className="text-slate-500 mb-6">You haven't borrowed any books yet.</p>
          <Link to="/" className="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold">Start Reading</Link>
        </div>
      ) : (
        <div className="space-y-4">
          {records.map(record => (
            <div key={record.id} className="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex gap-4">
              <img 
                src={record.book?.imageUrl} 
                className="w-20 h-28 object-cover rounded-lg shadow-sm" 
                alt={record.book?.title}
              />
              <div className="flex-1 flex flex-col">
                <h3 className="font-bold text-slate-800 leading-tight">{record.book?.title}</h3>
                <p className="text-slate-500 text-xs mt-1">Borrowed: {new Date(record.borrowDate).toLocaleDateString()}</p>
                <div className="mt-auto flex items-center justify-between">
                  <span className={`text-[10px] font-bold uppercase px-2 py-0.5 rounded ${
                    record.status === 'active' ? 'bg-amber-100 text-amber-600' : 'bg-slate-100 text-slate-500'
                  }`}>
                    {record.status === 'active' ? 'Active' : 'Returned'}
                  </span>
                  {record.status === 'active' && (
                    <button 
                      onClick={() => handleReturn(record.id)}
                      className="text-indigo-600 text-sm font-bold flex items-center gap-1 hover:underline"
                    >
                      <RotateCcw size={16} /> Return
                    </button>
                  )}
                </div>
              </div>
            </div>
          ))}
        </div>
      )}
    </div>
  );
};

const AdminDashboard = () => {
  const [db, setDb] = useState<AppState>(getDb());
  const [showAdd, setShowAdd] = useState(false);
  const [newBook, setNewBook] = useState({ title: '', author: '', category: '', description: '' });

  const activeLoans = db.records.filter(r => r.status === 'active');
  
  const handleAddBook = (e: React.FormEvent) => {
    e.preventDefault();
    const book: Book = {
      ...newBook,
      id: Math.random().toString(36).substr(2, 9),
      status: 'available',
      imageUrl: `https://picsum.photos/seed/${newBook.title.replace(/\s/g, '')}/400/600`
    };
    const updatedDb = { ...db, books: [...db.books, book] };
    saveDb(updatedDb);
    setDb(updatedDb);
    setShowAdd(false);
    setNewBook({ title: '', author: '', category: '', description: '' });
  };

  return (
    <div className="pb-24 pt-8 px-6">
      <div className="flex items-center justify-between mb-8">
        <div>
          <h1 className="text-3xl font-extrabold text-slate-900">Admin Panel</h1>
          <p className="text-slate-500 text-sm">System statistics & controls</p>
        </div>
        <button 
          onClick={() => setShowAdd(true)}
          className="bg-indigo-600 text-white p-3 rounded-2xl shadow-lg shadow-indigo-200"
        >
          <PlusCircle size={24} />
        </button>
      </div>

      <div className="grid grid-cols-2 gap-4 mb-8">
        <div className="bg-indigo-600 p-6 rounded-3xl text-white">
          <p className="text-indigo-100 text-xs font-bold uppercase tracking-wider mb-2">Total Books</p>
          <p className="text-4xl font-extrabold">{db.books.length}</p>
        </div>
        <div className="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
          <p className="text-slate-400 text-xs font-bold uppercase tracking-wider mb-2 text-rose-500">Active Loans</p>
          <p className="text-4xl font-extrabold text-slate-800">{activeLoans.length}</p>
        </div>
      </div>

      <section>
        <h2 className="text-lg font-bold text-slate-800 mb-4">Recent Borrowing Activity</h2>
        <div className="space-y-3">
          {db.records.slice(-5).reverse().map(record => {
            const user = db.users.find(u => u.id === record.userId);
            const book = db.books.find(b => b.id === record.bookId);
            return (
              <div key={record.id} className="bg-white p-4 rounded-2xl border border-slate-100 flex items-center justify-between">
                <div>
                  <p className="font-bold text-slate-800 text-sm">{book?.title}</p>
                  <p className="text-xs text-slate-500">Borrowed by {user?.fullName}</p>
                </div>
                <span className={`text-[10px] font-bold px-2 py-1 rounded-full ${
                  record.status === 'active' ? 'bg-amber-100 text-amber-600' : 'bg-slate-100 text-slate-500'
                }`}>
                  {record.status.toUpperCase()}
                </span>
              </div>
            );
          })}
        </div>
      </section>

      {showAdd && (
        <div className="fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] flex items-end sm:items-center justify-center p-0 sm:p-6">
          <div className="bg-white w-full max-w-md rounded-t-[2.5rem] sm:rounded-[2.5rem] p-8 shadow-2xl animate-in slide-in-from-bottom duration-300">
            <h2 className="text-2xl font-bold mb-6">Add New Book</h2>
            <form onSubmit={handleAddBook} className="space-y-4">
              <input 
                type="text" placeholder="Book Title" required
                value={newBook.title} onChange={e => setNewBook({ ...newBook, title: e.target.value })}
                className="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500"
              />
              <input 
                type="text" placeholder="Author" required
                value={newBook.author} onChange={e => setNewBook({ ...newBook, author: e.target.value })}
                className="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500"
              />
              <input 
                type="text" placeholder="Category" required
                value={newBook.category} onChange={e => setNewBook({ ...newBook, category: e.target.value })}
                className="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500"
              />
              <textarea 
                placeholder="Description"
                value={newBook.description} onChange={e => setNewBook({ ...newBook, description: e.target.value })}
                className="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500"
              />
              <div className="flex gap-4 pt-4">
                <button 
                  type="button" onClick={() => setShowAdd(false)}
                  className="flex-1 bg-slate-100 text-slate-600 py-3 rounded-xl font-bold"
                >
                  Cancel
                </button>
                <button 
                  type="submit"
                  className="flex-1 bg-indigo-600 text-white py-3 rounded-xl font-bold shadow-lg shadow-indigo-200"
                >
                  Save Book
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

const AdminUsers = () => {
  const users = getDb().users.filter(u => u.role === 'user');
  return (
    <div className="pb-24 pt-8 px-6">
      <h1 className="text-3xl font-extrabold text-slate-900 mb-6">Library Members</h1>
      <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        {users.map((user, idx) => (
          <div key={user.id} className={`p-4 flex items-center gap-4 ${idx !== users.length - 1 ? 'border-b border-slate-100' : ''}`}>
            <div className="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center text-slate-500 font-bold">
              {user.fullName.charAt(0)}
            </div>
            <div>
              <p className="font-bold text-slate-800">{user.fullName}</p>
              <p className="text-xs text-slate-500">@{user.username}</p>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
};

// --- App Root ---

const App = () => {
  const { user, login, logout } = useAuth();

  return (
    <HashRouter>
      <div className="max-w-screen-md mx-auto min-h-screen bg-slate-50">
        {!user ? (
          <Routes>
            <Route path="*" element={<Login onLogin={login} />} />
          </Routes>
        ) : (
          <>
            <Navbar role={user.role} onLogout={logout} />
            <Routes>
              {user.role === 'user' ? (
                <>
                  <Route path="/" element={<UserHome userId={user.id} />} />
                  <Route path="/history" element={<UserHistory userId={user.id} />} />
                  <Route path="*" element={<Navigate to="/" />} />
                </>
              ) : (
                <>
                  <Route path="/admin/dashboard" element={<AdminDashboard />} />
                  <Route path="/admin/users" element={<AdminUsers />} />
                  <Route path="/" element={<UserHome userId={user.id} />} />
                  <Route path="*" element={<Navigate to="/admin/dashboard" />} />
                </>
              )}
            </Routes>
          </>
        )}
      </div>
    </HashRouter>
  );
};

export default App;
