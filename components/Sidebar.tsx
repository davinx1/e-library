
import React from 'react';
import { User, UserRole } from '../types';

interface SidebarProps {
  user: User;
  onLogout: () => void;
}

const Sidebar: React.FC<SidebarProps> = ({ user, onLogout }) => {
  const getRoleIcon = () => {
    switch (user.role) {
      case UserRole.ADMIN: return '🛡️';
      case UserRole.LIBRARIAN: return '🔖';
      case UserRole.READER: return '📖';
    }
  };

  return (
    <aside className="w-64 hidden md:flex flex-col bg-slate-900 text-white border-r border-slate-800">
      <div className="p-6">
        <div className="flex items-center gap-3 mb-8">
          <div className="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center font-bold text-xl">
            L
          </div>
          <span className="text-xl font-bold tracking-tight">Lumina</span>
        </div>

        <nav className="space-y-2">
          <div className="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 px-2">
            Main Menu
          </div>
          <a href="#" className="flex items-center gap-3 px-3 py-2 bg-slate-800 rounded-lg text-white">
            <span>🏠</span> Dashboard
          </a>
          <a href="#" className="flex items-center gap-3 px-3 py-2 text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition-colors">
            <span>📚</span> Books
          </a>
          <a href="#" className="flex items-center gap-3 px-3 py-2 text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition-colors">
            <span>🔄</span> Borrowings
          </a>
          {user.role === UserRole.ADMIN && (
            <a href="#" className="flex items-center gap-3 px-3 py-2 text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition-colors">
              <span>👥</span> Users
            </a>
          )}
        </nav>
      </div>

      <div className="mt-auto p-6 border-t border-slate-800">
        <div className="flex items-center gap-3 mb-6">
          <img src={user.avatar} alt={user.username} className="w-10 h-10 rounded-full border-2 border-slate-700" />
          <div className="overflow-hidden">
            <p className="text-sm font-semibold truncate">{user.username}</p>
            <p className="text-xs text-slate-400 capitalize">{user.role}</p>
          </div>
        </div>
        <button 
          onClick={onLogout}
          className="w-full flex items-center justify-center gap-2 px-4 py-2 bg-slate-800 hover:bg-red-600/20 hover:text-red-400 rounded-lg transition-all text-sm font-medium"
        >
          <span>🚪</span> Sign Out
        </button>
      </div>
    </aside>
  );
};

export default Sidebar;
