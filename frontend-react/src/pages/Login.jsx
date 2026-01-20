import { useState } from "react";
import { useNavigate } from "react-router-dom";
import API from "../api";
import { useAuth } from "../context/AuthContext";

export default function Login() {
    const [email, setEmail] = useState("");
    const [password, setPassword] = useState("");
    const navigate = useNavigate();
    const { login } = useAuth();

    const handleSubmit = async (e) => {
        e.preventDefault();

        try {
            // 1️⃣ LOGIN
            const res = await API.post("/login", { email, password });

            console.log("LOGIN RESPONSE:", res.data);

            const token = res.data.token;
            if (!token) throw new Error("Token tidak ditemukan");

            // 2️⃣ SIMPAN TOKEN DULU
            localStorage.setItem("token", token);

            // 3️⃣ AMBIL DATA USER
            const userRes = await API.get("/user");

            console.log("USER DATA:", userRes.data);

            // 4️⃣ SIMPAN KE CONTEXT
            login(userRes.data, token);

            navigate("/");
        } catch (err) {
            console.error("LOGIN ERROR:", err);
            alert("Login gagal! Email / password salah");
        }
    };

    return (
        <div className="min-h-screen flex items-center justify-center bg-gray-100">
            <form
                onSubmit={handleSubmit}
                className="bg-white p-8 rounded-xl shadow-lg w-full max-w-md"
            >
                <h2 className="text-3xl font-bold mb-6 text-center text-indigo-600">
                    Login
                </h2>

                <input
                    type="email"
                    placeholder="Email"
                    className="w-full mb-4 p-3 border rounded"
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    required
                />

                <input
                    type="password"
                    placeholder="Password"
                    className="w-full mb-6 p-3 border rounded"
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    required
                />

                <button
                    type="submit"
                    className="w-full bg-indigo-600 text-white py-3 rounded font-semibold hover:bg-indigo-700"
                >
                    Login
                </button>

                <p className="text-center mt-4">
                    Belum punya akun?{" "}
                    <Link to="/register" className="text-indigo-600 hover:underline">
                        Register di sini
                    </Link>
                </p>
            </form>
        </div>
    );
}
