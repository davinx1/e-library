
import React, { useState } from 'react';
import { Book, Borrowing, User } from '../types';

interface LibrarianDashboardProps {
  books: Book[];
  onAddBook: (book: Book) => void;
  onUpdateBook: (book: Book) => void;
  onDeleteBook: (id: string) => void;
  borrowings: Borrowing[];
  onReturnBook: (borrowingId: string) => void;
  users: User[];
}

const LibrarianDashboard: React.FC<LibrarianDashboardProps> = ({ 
  books, onAddBook, onUpdateBook, onDeleteBook, borrowings, onReturnBook, users 
}) => {
  const [showAddModal, setShowAddModal] = useState(false);
  const [newBook, setNewBook] = useState<Partial<Book>>({
    title: '', author: '', isbn: '', category: '', quantity: 1, description: '', coverImage: ''
  });

  const activeBorrowings = borrowings.filter(b => b.status === 'borrowed');

  const handleAddSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const book: Book = {
      ...newBook as Book,
      id: 'b' + Date.now(),
      available: newBook.quantity || 1,
      coverImage: newBook.coverImage || `https://picsum.photos/seed/${newBook.title}/400/600`
    };
    onAddBook(book);
    setShowAddModal(false);
    setNewBook({ title: '', author: '', isbn: '', category: '', quantity: 1, description: '', coverImage: '' });
  };

  return (
    <div className="space-y-8 animate-in slide-in-from-bottom-4 duration-500">
      <header className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 className="text-3xl font-bold text-slate-900">Library Management</h1>
          <p className="text-slate-500">Manage inventory and monitor reader activities.</p>
        </div>
        <button 
          onClick={() => setShowAddModal(true)}
          className="px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all flex items-center justify-center gap-2"
        >
          <span>➕</span> Add New Book
        </button>
      </header>

      <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {/* Inventory Section */}
        <div className="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
          <h3 className="text-lg font-bold text-slate-900 mb-6">Inventory Status</h3>
          <div className="overflow-x-auto">
            <table className="w-full">
              <thead>
                <tr className="text-left border-b border-slate-100 text-slate-400 text-xs font-semibold uppercase tracking-wider">
                  <th className="pb-3 px-2">Book Title</th>
                  <th className="pb-3 px-2">Stock</th>
                  <th className="pb-3 px-2">Status</th>
                  <th className="pb-3 px-2 text-right">Actions</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-50">
                {books.map(book => (
                  <tr key={book.id} className="hover:bg-slate-50/50 transition-colors">
                    <td className="py-4 px-2">
                      <div className="flex items-center gap-3">
                        <img src={book.coverImage} className="w-8 h-10 rounded object-cover shadow-sm" alt="" />
                        <div>
                          <p className="font-semibold text-slate-700 text-sm line-clamp-1">{book.title}</p>
                          <p className="text-xs text-slate-400">{book.author}</p>
                        </div>
                      </div>
                    </td>
                    <td className="py-4 px-2 text-sm text-slate-600 font-medium">
                      {book.available} / {book.quantity}
                    </td>
                    <td className="py-4 px-2">
                      <span className={`px-2 py-1 rounded-full text-[10px] font-bold uppercase ${
                        book.available > 0 ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-600'
                      }`}>
                        {book.available > 0 ? 'In Stock' : 'Out of Stock'}
                      </span>
                    </td>
                    <td className="py-4 px-2 text-right">
                      <button className="text-slate-400 hover:text-indigo-600 mx-1">✏️</button>
                      <button 
                        onClick={() => onDeleteBook(book.id)}
                        className="text-slate-400 hover:text-red-600 mx-1"
                      >
                        🗑️
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>

        {/* Recent Borrowings */}
        <div className="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
          <h3 className="text-lg font-bold text-slate-900 mb-6">Recent Borrowings</h3>
          <div className="space-y-4">
            {activeBorrowings.length === 0 ? (
              <p className="text-center text-slate-400 py-10">No active borrowings recorded.</p>
            ) : (
              activeBorrowings.map(borrow => {
                const book = books.find(b => b.id === borrow.bookId);
                const user = users.find(u => u.id === borrow.userId);
                return (
                  <div key={borrow.id} className="flex items-center justify-between p-4 bg-slate-50 rounded-xl border border-slate-100">
                    <div className="flex items-center gap-4">
                      <div className="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-lg">
                        📖
                      </div>
                      <div>
                        <p className="text-sm font-bold text-slate-900">{book?.title}</p>
                        <p className="text-xs text-slate-500">Borrowed by <span className="font-semibold text-indigo-600">{user?.username}</span></p>
                      </div>
                    </div>
                    <div className="flex flex-col items-end gap-2">
                      <span className="text-[10px] text-slate-400 font-medium">{borrow.borrowDate}</span>
                      <button 
                        onClick={() => onReturnBook(borrow.id)}
                        className="px-3 py-1 bg-white border border-slate-200 text-slate-600 text-[11px] font-bold rounded-lg hover:bg-emerald-50 hover:text-emerald-600 hover:border-emerald-200 transition-all"
                      >
                        Process Return
                      </button>
                    </div>
                  </div>
                );
              })
            )}
          </div>
        </div>
      </div>

      {/* Add Book Modal */}
      {showAddModal && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
          <div className="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-200">
            <div className="p-6 border-b border-slate-100 flex items-center justify-between">
              <h3 className="text-xl font-bold text-slate-900">New Inventory Entry</h3>
              <button onClick={() => setShowAddModal(false)} className="text-slate-400 hover:text-slate-600">✕</button>
            </div>
            <form onSubmit={handleAddSubmit} className="p-6 space-y-4">
              <div className="grid grid-cols-2 gap-4">
                <div className="col-span-2">
                  <label className="block text-xs font-bold text-slate-500 uppercase mb-1">Book Title</label>
                  <input 
                    type="text" 
                    className="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                    value={newBook.title}
                    onChange={e => setNewBook({...newBook, title: e.target.value})}
                    required
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-slate-500 uppercase mb-1">Author</label>
                  <input 
                    type="text" 
                    className="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                    value={newBook.author}
                    onChange={e => setNewBook({...newBook, author: e.target.value})}
                    required
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-slate-500 uppercase mb-1">ISBN</label>
                  <input 
                    type="text" 
                    className="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                    value={newBook.isbn}
                    onChange={e => setNewBook({...newBook, isbn: e.target.value})}
                    required
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-slate-500 uppercase mb-1">Category</label>
                  <input 
                    type="text" 
                    className="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                    value={newBook.category}
                    onChange={e => setNewBook({...newBook, category: e.target.value})}
                  />
                </div>
                <div>
                  <label className="block text-xs font-bold text-slate-500 uppercase mb-1">Quantity</label>
                  <input 
                    type="number" 
                    className="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                    value={newBook.quantity}
                    onChange={e => setNewBook({...newBook, quantity: parseInt(e.target.value)})}
                  />
                </div>
              </div>
              <div>
                <label className="block text-xs font-bold text-slate-500 uppercase mb-1">Description</label>
                <textarea 
                  className="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none h-24 resize-none"
                  value={newBook.description}
                  onChange={e => setNewBook({...newBook, description: e.target.value})}
                ></textarea>
              </div>
              <div className="flex gap-4 pt-4">
                <button 
                  type="button"
                  onClick={() => setShowAddModal(false)}
                  className="flex-1 py-3 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition-all"
                >
                  Cancel
                </button>
                <button 
                  type="submit"
                  className="flex-1 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition-all"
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

export default LibrarianDashboard;
