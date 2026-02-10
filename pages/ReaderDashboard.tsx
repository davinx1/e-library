
import React, { useState, useMemo } from 'react';
import { Book, Borrowing, User } from '../types';

interface ReaderDashboardProps {
  books: Book[];
  borrowings: Borrowing[];
  onBorrow: (bookId: string) => void;
  onReturn: (borrowingId: string) => void;
  currentUser: User;
}

const ReaderDashboard: React.FC<ReaderDashboardProps> = ({ 
  books, borrowings, onBorrow, onReturn, currentUser 
}) => {
  const [filter, setFilter] = useState('');
  const [categoryFilter, setCategoryFilter] = useState('All');

  const categories = useMemo(() => {
    const cats = new Set(books.map(b => b.category));
    return ['All', ...Array.from(cats)];
  }, [books]);

  const myBorrowings = borrowings.filter(b => b.userId === currentUser.id && b.status === 'borrowed');
  const pastBorrowings = borrowings.filter(b => b.userId === currentUser.id && b.status === 'returned');

  const filteredBooks = books.filter(book => {
    const matchesSearch = book.title.toLowerCase().includes(filter.toLowerCase()) || 
                         book.author.toLowerCase().includes(filter.toLowerCase());
    const matchesCategory = categoryFilter === 'All' || book.category === categoryFilter;
    return matchesSearch && matchesCategory;
  });

  return (
    <div className="space-y-8 animate-in fade-in zoom-in-95 duration-500">
      <div className="relative overflow-hidden bg-indigo-600 rounded-3xl p-8 text-white shadow-xl">
        <div className="relative z-10 max-w-2xl">
          <h1 className="text-4xl font-bold mb-2">Hello, {currentUser.username}!</h1>
          <p className="text-indigo-100 text-lg mb-6">Find your next adventure among our thousands of digital collections.</p>
          <div className="relative max-w-md">
            <span className="absolute left-4 top-1/2 -translate-y-1/2 text-indigo-400">🔍</span>
            <input 
              type="text" 
              placeholder="Search for books, authors..."
              value={filter}
              onChange={(e) => setFilter(e.target.value)}
              className="w-full pl-12 pr-4 py-3 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl text-white placeholder-indigo-200 outline-none focus:ring-2 focus:ring-white/50 transition-all"
            />
          </div>
        </div>
        <div className="absolute right-0 top-0 w-1/2 h-full bg-gradient-to-l from-indigo-500/20 to-transparent pointer-events-none"></div>
        <span className="absolute -bottom-10 -right-10 text-[12rem] opacity-10 select-none">📚</span>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
        {/* Left: Categories & Personal */}
        <div className="space-y-6">
          <div className="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <h3 className="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">Categories</h3>
            <div className="space-y-1">
              {categories.map(cat => (
                <button 
                  key={cat}
                  onClick={() => setCategoryFilter(cat)}
                  className={`w-full text-left px-4 py-2 rounded-xl text-sm transition-all ${
                    categoryFilter === cat ? 'bg-indigo-50 text-indigo-600 font-bold' : 'text-slate-500 hover:bg-slate-50'
                  }`}
                >
                  {cat}
                </button>
              ))}
            </div>
          </div>

          <div className="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <h3 className="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">My Bookshelves</h3>
            <div className="space-y-4">
              <div className="flex items-center justify-between text-sm">
                <span className="text-slate-600">Currently Borrowed</span>
                <span className="px-2 py-0.5 bg-indigo-100 text-indigo-600 rounded-full text-xs font-bold">{myBorrowings.length}</span>
              </div>
              {myBorrowings.map(borrow => {
                const book = books.find(b => b.id === borrow.bookId);
                return (
                  <div key={borrow.id} className="p-3 bg-slate-50 rounded-xl flex items-center gap-3">
                    <img src={book?.coverImage} className="w-8 h-10 object-cover rounded shadow-sm" alt="" />
                    <div className="overflow-hidden">
                      <p className="text-xs font-bold text-slate-900 truncate">{book?.title}</p>
                      <button 
                        onClick={() => onReturn(borrow.id)}
                        className="text-[10px] text-indigo-600 font-bold hover:underline"
                      >
                        Return Now
                      </button>
                    </div>
                  </div>
                );
              })}
            </div>
          </div>
        </div>

        {/* Right: Book Grid */}
        <div className="lg:col-span-3">
          <div className="flex items-center justify-between mb-6">
            <h3 className="text-xl font-bold text-slate-900">Explore Collection</h3>
            <span className="text-sm text-slate-500">{filteredBooks.length} books found</span>
          </div>
          
          <div className="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
            {filteredBooks.map(book => (
              <div key={book.id} className="group bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col">
                <div className="relative aspect-[2/3] overflow-hidden">
                  <img src={book.coverImage} className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt={book.title} />
                  <div className="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                    <button 
                      onClick={() => onBorrow(book.id)}
                      disabled={book.available === 0}
                      className="w-full py-2 bg-white text-slate-900 text-sm font-bold rounded-xl shadow-lg transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300"
                    >
                      {book.available > 0 ? 'Borrow Now' : 'Out of Stock'}
                    </button>
                  </div>
                  {book.available > 0 && (
                    <span className="absolute top-2 right-2 px-2 py-1 bg-emerald-500 text-white text-[10px] font-bold rounded-lg shadow-sm">
                      {book.available} Available
                    </span>
                  )}
                </div>
                <div className="p-4 flex-1 flex flex-col">
                  <span className="text-[10px] font-bold text-indigo-500 uppercase tracking-widest mb-1">{book.category}</span>
                  <h4 className="text-sm font-bold text-slate-900 line-clamp-1 group-hover:text-indigo-600 transition-colors">{book.title}</h4>
                  <p className="text-xs text-slate-500 mb-4">{book.author}</p>
                </div>
              </div>
            ))}
          </div>
          {filteredBooks.length === 0 && (
            <div className="py-20 text-center">
              <span className="text-6xl mb-4 block">🧐</span>
              <h3 className="text-xl font-bold text-slate-900">No books match your criteria</h3>
              <p className="text-slate-500">Try adjusting your search or category filters.</p>
            </div>
          )}
        </div>
      </div>
    </div>
  );
};

export default ReaderDashboard;
