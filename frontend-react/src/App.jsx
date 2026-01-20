import { Routes, Route, Link, useNavigate } from "react-router-dom";
import Login from "./pages/Login";
import Register from "./pages/Register";
import PostList from "./pages/PostList";
import PostForm from "./pages/PostForm";
import ProtectedRoute from "./ProtectedRoute";

export default function App() {
    const navigate = useNavigate();
    const token = localStorage.getItem("token");

    const logout = () => {
        localStorage.removeItem("token");
        navigate("/login");
    };

    return (
        <div className="min-h-screen bg-gradient-to-br from-gray-100 to-indigo-50">
            {/* ===== NAVBAR ===== */}
            <nav className="bg-gradient-to-r from-indigo-600 to-purple-600 shadow-lg">
                <div className="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
                    
                    {/* Logo */}
                    <Link
                        to="/"
                        className="text-white text-2xl font-extrabold tracking-wide"
                    >
                        RekayasaWeb 🚀
                    </Link>

                    {/* MENU */}
                    <div className="flex items-center gap-3">
                        {/* ✅ Buat Post – hanya jika login */}
                        {token && (
                            <Link
                                to="/posts/create"
                                className="bg-white/20 text-white px-4 py-2 rounded-full font-semibold hover:bg-white/30 transition"
                            >
                                + Buat Post
                            </Link>
                        )}

                        {/* Login / Logout */}
                        {!token ? (
                            <div className="flex gap-3">
                                <Link
                                    to="/login"
                                    className="bg-white text-indigo-600 px-5 py-2 rounded-full font-semibold hover:bg-gray-100 transition"
                                >
                                    Login
                                </Link>
                                <Link
                                    to="/register"
                                    className="bg-indigo-600 text-white px-5 py-2 rounded-full font-semibold hover:bg-indigo-700 transition"
                                >
                                    Register
                                </Link>
                            </div>
                        ) : (
                            <button
                                onClick={logout}
                                className="bg-red-500 text-white px-5 py-2 rounded-full font-semibold hover:bg-red-600 transition"
                            >
                                Logout
                            </button>
                        )}
                    </div>
                </div>
            </nav>

            {/* ===== PAGE CONTENT ===== */}
            <main className="max-w-6xl mx-auto p-6">
                <Routes>
                    <Route path="/" element={<PostList />} />
                    <Route path="/login" element={<Login />} />
                    <Route path="/register" element={<Register />} />
                    <Route path="/posts/create" element={<ProtectedRoute><PostForm /></ProtectedRoute>} />
                    <Route path="/posts/edit/:id" element={<ProtectedRoute><PostForm /></ProtectedRoute>} />
                </Routes>
            </main>
        </div>
    );
}
