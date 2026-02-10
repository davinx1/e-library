import React, { useState, useEffect, useMemo } from 'react';
import { User, UserRole, Book, Project, Borrowing } from './types';
import { INITIAL_USERS, INITIAL_BOOKS, INITIAL_BORROWINGS } from './mockData';

const DEPARTMENTS = [
  'Agric Extension and Economics', 'Agronomy', 'Animal Science', 'Crop Production', 
  'Forestry and Wildlife Conservation', 'Home Economics', 'Soil Science & Land Resources Management', 
  'History', 'Arabic Studies', 'Theatre and Film Studies', 'French', 'English and Literary Studies', 
  'Languages and Linguistic', 'Mass Communication', 'Information and Communication Technology', 
  'Computer Science', 'Data Science and Artificial Intelligence', 'Software Engineering', 
  'Science Education', 'Counselling, Educational Psychology and Human Development', 
  'Educational Foundations', 'Library and Information Science', 'Social Science Education', 
  'Human Kinetics and Physical Education', 'Vocational and Technology Education', 'Arts Education', 
  'Agric and Bio-resources Engineering', 'Civil Engineering', 'Mechanical Engineering', 
  'Electrical or Electronics Engineering', 'Medical Lab Science', 'Public Health', 
  'Environmental Health', 'Nursing', 'Private & Property Law', 'Hospitality and Tourism Management', 
  'Accounting', 'Business Administration', 'Public Administration', 'CRS', 'Islamic Studies', 
  'Biological Sciences', 'Mathematics and Statistics', 'Physics', 'Chemical Sciences', 
  'Peace and Conflict Studies', 'Economics', 'Political and International Relations', 
  'Geography', 'Sociology'
].sort();

// --- Components ---

const Navbar: React.FC<{ user: User }> = ({ user }) => (
  <header className="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 sticky top-0 z-50">
    <div className="flex items-center gap-4 flex-1">
      <div className="relative w-full max-w-lg hidden sm:block">
        <span className="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">🔍</span>
        <input 
          type="text" 
          placeholder="Search for titles or departments..." 
          className="w-full pl-12 pr-4 py-3 bg-slate-50 border border-transparent rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none"
        />
      </div>
    </div>
    <div className="flex items-center gap-6">
      <div className="flex items-center gap-3">
        <div className="text-right hidden sm:block">
          <p className="text-sm font-bold text-slate-800">{user.username}</p>
          <p className="text-[10px] text-indigo-500 uppercase font-black tracking-widest">{user.role}</p>
        </div>
        <img src={user.avatar} alt="" className="w-12 h-12 rounded-2xl border-2 border-slate-50 shadow-sm" />
      </div>
    </div>
  </header>
);

const Sidebar: React.FC<{ user: User, onLogout: () => void, setView: (v: any) => void, currentView: string }> = ({ user, onLogout, setView, currentView }) => (
  <aside className="w-72 hidden md:flex flex-col bg-slate-900 text-white border-r border-slate-800 shrink-0">
    <div className="p-8">
      <div className="flex items-center gap-3 mb-12">
        <div className="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center font-black text-2xl shadow-xl shadow-indigo-600/30">L</div>
        <div>
          <span className="text-2xl font-black tracking-tighter block leading-none">LUMINA</span>
          <span className="text-[10px] text-slate-500 font-bold uppercase tracking-[0.2em]">University Lib</span>
        </div>
      </div>
      
      <nav className="space-y-2">
        {[
          { id: 'dashboard', label: 'Overview', icon: '📊' },
          { id: 'catalog', label: 'Knowledge Hub', icon: '📚' },
          { id: 'projects', label: 'Research Works', icon: '🎓' },
        ].map(item => (
          <button 
            key={item.id}
            onClick={() => setView(item.id)} 
            className={`w-full flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all duration-300 font-bold text-sm ${currentView === item.id ? 'bg-indigo-600 shadow-xl shadow-indigo-600/20 text-white' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white'}`}
          >
            <span className="text-lg">{item.icon}</span> {item.label}
          </button>
        ))}
      </nav>
    </div>
    
    <div className="mt-auto p-8">
      <button onClick={onLogout} className="w-full flex items-center justify-center gap-3 px-4 py-4 bg-rose-500/10 text-rose-400 hover:bg-rose-500 hover:text-white rounded-2xl transition-all font-black text-sm uppercase tracking-widest">
        <span>🚪</span> Sign Out
      </button>
    </div>
  </aside>
);

const App: React.FC = () => {
  const [view, setView] = useState<'dashboard' | 'projects' | 'catalog'>('dashboard');
  const [currentUser, setCurrentUser] = useState<User | null>(() => {
    const saved = localStorage.getItem('currentUser');
    return saved ? JSON.parse(saved) : null;
  });

  const [books] = useState<Book[]>(INITIAL_BOOKS);
  const [borrowings] = useState<Borrowing[]>(INITIAL_BORROWINGS);
  const [projects] = useState<Project[]>(() => {
    const saved = localStorage.getItem('projects');
    return saved ? JSON.parse(saved) : [
      { id: 'p1', title: 'Impact of ICT on Academic Libraries in Nigeria', studentName: 'Chima Obi', department: 'Computer Science', year: 2024 }
    ];
  });

  const [filters, setFilters] = useState({ format: 'All', department: 'All' });
  const [deptSearch, setDeptSearch] = useState('');

  const filteredDepts = useMemo(() => {
    return DEPARTMENTS.filter(d => d.toLowerCase().includes(deptSearch.toLowerCase()));
  }, [deptSearch]);

  useEffect(() => {
    if (currentUser) localStorage.setItem('currentUser', JSON.stringify(currentUser));
  }, [currentUser]);

  const filteredBooks = useMemo(() => {
    return books.filter(b => {
      const matchFormat = filters.format === 'All' || b.format === filters.format;
      const matchDept = filters.department === 'All' || b.category === filters.department;
      return matchFormat && matchDept;
    });
  }, [books, filters]);

  if (!currentUser) {
    return (
      <div className="min-h-screen flex items-center justify-center bg-slate-950 p-6 relative overflow-hidden font-inter text-slate-900">
        <div className="w-full max-w-md bg-white rounded-[2.5rem] shadow-2xl p-12 border border-slate-100 relative z-10 text-center">
          <div className="w-20 h-20 bg-indigo-600 rounded-3xl flex items-center justify-center font-black text-4xl text-white mx-auto mb-6 shadow-2xl">L</div>
          <h1 className="text-3xl font-black text-slate-900 tracking-tight">University Login</h1>
          <p className="text-slate-500 mt-2 mb-10 font-medium">Select a role to enter the portal</p>
          <div className="space-y-4">
            <button onClick={() => setCurrentUser(INITIAL_USERS[0])} className="w-full py-5 bg-indigo-600 text-white font-black rounded-3xl hover:bg-indigo-700 transition-all">Admin</button>
            <button onClick={() => setCurrentUser(INITIAL_USERS[1])} className="w-full py-5 bg-slate-900 text-white font-black rounded-3xl hover:bg-slate-950 transition-all">Librarian</button>
            <button onClick={() => setCurrentUser(INITIAL_USERS[2])} className="w-full py-5 bg-slate-100 text-slate-800 font-black rounded-3xl hover:bg-slate-200 transition-all">Student</button>
          </div>
        </div>
      </div>
    );
  }

  return (
    <div className="flex h-screen bg-slate-50 overflow-hidden font-inter text-slate-900">
      <Sidebar user={currentUser} onLogout={() => { setCurrentUser(null); localStorage.removeItem('currentUser'); }} setView={setView} currentView={view} />
      <div className="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
        <Navbar user={currentUser} />
        <main className="flex-1 overflow-y-auto p-10 space-y-12">
          
          {view === 'dashboard' && (
            <div className="space-y-12 animate-in fade-in duration-700">
              <header className="flex justify-between items-end">
                <div>
                  <p className="text-indigo-600 font-black text-[10px] uppercase tracking-[0.3em] mb-2">Academic Overview</p>
                  <h1 className="text-5xl font-black tracking-tighter">Library Statistics</h1>
                </div>
              </header>

              <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
                 {[
                   { label: 'Cloud Resources', val: books.filter(b => b.format.includes('Electronic')).length, icon: '☁️', color: 'bg-cyan-500' },
                   { label: 'Physical Assets', val: books.filter(b => b.format.includes('Print')).length, icon: '📦', color: 'bg-indigo-500' },
                   { label: 'Active Borrowers', val: borrowings.length, icon: '🔄', color: 'bg-amber-500' },
                 ].map((s, i) => (
                   <div key={i} className="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
                      <div className={`w-14 h-14 ${s.color} rounded-2xl flex items-center justify-center text-2xl text-white shadow-lg mb-6`}>{s.icon}</div>
                      <p className="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">{s.label}</p>
                      <p className="text-3xl font-black tracking-tight">{s.val}</p>
                   </div>
                 ))}
              </div>

              <div className="bg-slate-900 rounded-[3rem] p-12 text-white relative overflow-hidden shadow-2xl">
                <div className="relative z-10">
                  <span className="inline-block px-4 py-1.5 bg-indigo-600 rounded-xl text-[10px] font-black uppercase tracking-widest mb-6">Inventory Note</span>
                  <h2 className="text-4xl font-black mb-6 leading-tight tracking-tight">Mixed Mode Repository</h2>
                  <p className="text-slate-400 text-lg mb-10 max-w-2xl leading-relaxed">Our repository provides instant access to <strong>E-books</strong> and tracking for <strong>Offline Collections</strong>. Digital resources are freely available to all students 24/7 without requests.</p>
                  <button onClick={() => setView('catalog')} className="px-10 py-4 bg-white text-slate-900 font-black rounded-2xl hover:bg-slate-50 transition-all text-sm uppercase tracking-widest">Explore Catalog</button>
                </div>
              </div>
            </div>
          )}

          {view === 'catalog' && (
            <div className="space-y-8 animate-in fade-in duration-500">
               <div className="flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
                <div>
                  <h2 className="text-4xl font-black tracking-tight">Academic Hub</h2>
                  <p className="text-slate-500 font-medium">Access cloud resources or reserve physical stock.</p>
                </div>
                <div className="flex gap-4 items-end">
                  <div className="flex flex-col gap-1.5">
                    <span className="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Search Dept</span>
                    <input 
                      type="text" 
                      placeholder="Type to filter..." 
                      value={deptSearch}
                      onChange={(e) => setDeptSearch(e.target.value)}
                      className="px-4 py-3.5 bg-white border border-slate-200 rounded-2xl text-sm font-bold outline-none focus:ring-2 focus:ring-indigo-500 shadow-sm w-[200px]"
                    />
                  </div>
                  <div className="flex flex-col gap-1.5">
                    <span className="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Select Dept</span>
                    <select 
                      value={filters.department} 
                      onChange={e => setFilters(f => ({...f, department: e.target.value}))}
                      className="px-6 py-3.5 bg-white border border-slate-200 rounded-2xl text-sm font-bold outline-none focus:ring-2 focus:ring-indigo-500 shadow-sm min-w-[240px]"
                    >
                      <option value="All">All Departments</option>
                      {filteredDepts.map(d => <option key={d} value={d}>{d}</option>)}
                    </select>
                  </div>
                </div>
              </div>

              <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                {filteredBooks.length > 0 ? filteredBooks.map(b => {
                  const isDigital = b.format.includes('Electronic') || b.format.includes('E-books');
                  return (
                    <div key={b.id} className="bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden flex flex-col group hover:shadow-2xl transition-all duration-500">
                      <div className="relative aspect-[3/4] overflow-hidden">
                        <img src={b.coverImage} className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000" alt="" />
                        <div className="absolute top-6 left-6 flex flex-col gap-2">
                          <span className={`px-4 py-1.5 ${isDigital ? 'bg-cyan-600' : 'bg-indigo-600'} text-white text-[9px] font-black uppercase rounded-xl shadow-lg`}>
                            {isDigital ? 'Cloud Asset' : 'Physical Asset'}
                          </span>
                        </div>
                      </div>
                      <div className="p-8 flex-1 flex flex-col">
                         <span className={`text-[10px] font-black ${isDigital ? 'text-cyan-600' : 'text-indigo-600'} tracking-[0.2em] mb-4 uppercase`}>{b.classificationCode}</span>
                         <h3 className="font-black text-xl mb-1 tracking-tight line-clamp-2 leading-tight group-hover:text-indigo-600 transition-colors">{b.title}</h3>
                         <p className="text-sm font-bold text-slate-400 mb-6 italic">{b.author}</p>
                         
                         <div className="mt-auto pt-6 border-t border-slate-50">
                            {isDigital ? (
                              <button className="w-full py-3 bg-cyan-600 text-white font-black text-[10px] uppercase tracking-widest rounded-xl hover:bg-cyan-700 transition-all shadow-lg shadow-cyan-600/10">Read Online</button>
                            ) : (
                              <div className="flex justify-between items-center">
                                <div className="flex items-center gap-2">
                                  <div className={`w-2 h-2 rounded-full ${b.available > 0 ? 'bg-emerald-500' : 'bg-rose-500'}`}></div>
                                  <span className={`text-[10px] font-black uppercase tracking-widest ${b.available > 0 ? 'text-emerald-500' : 'text-rose-500'}`}>{b.available > 0 ? 'In Stock' : 'On Loan'}</span>
                                </div>
                                <button className="px-4 py-2 bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-indigo-600 transition-all">Request</button>
                              </div>
                            )}
                         </div>
                      </div>
                    </div>
                  )
                }) : (
                  <div className="col-span-full py-20 text-center">
                    <p className="text-slate-400 font-bold uppercase tracking-widest">No matching assets found</p>
                  </div>
                )}
              </div>
            </div>
          )}

          {view === 'projects' && (
            <div className="space-y-12 animate-in fade-in duration-500">
              <header className="flex justify-between items-center">
                <div>
                  <h2 className="text-4xl font-black tracking-tight">Research Repository</h2>
                  <p className="text-slate-500 font-medium">Digital access to approved final year dissertations.</p>
                </div>
              </header>
              <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                {projects.map(p => (
                  <div key={p.id} className="bg-white p-10 rounded-[3rem] border border-slate-100 hover:border-indigo-200 transition-all flex flex-col group">
                    <div className="flex justify-between text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-10">
                      <span className="bg-slate-50 px-3 py-1 rounded-lg">{p.department}</span>
                      <span className="text-indigo-600">{p.year}</span>
                    </div>
                    <h3 className="text-2xl font-black mb-10 flex-1 leading-tight tracking-tight group-hover:text-indigo-600 transition-colors">{p.title}</h3>
                    <div className="pt-8 border-t border-slate-50 flex items-center justify-between">
                       <div className="flex items-center gap-4">
                          <div className="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-black">🎓</div>
                          <span className="text-sm font-black text-slate-700">{p.studentName}</span>
                       </div>
                       <button className="p-3 bg-indigo-600 text-white rounded-xl shadow-lg">📥</button>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          )}
        </main>
      </div>
    </div>
  );
};

export default App;