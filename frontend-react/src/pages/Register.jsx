import { useState } from "react";
import { useNavigate, Link } from "react-router-dom";
import API from "../api";
import { useAuth } from "../context/AuthContext";

export default function Register() {
    const [name, setName] = useState("");
    const [email, setEmail] = useState("");
    const [password, setPassword] = useState("");
    const [passwordConfirmation, setPasswordConfirmation] = useState("");
    const navigate = useNavigate();
    const { login } = useAuth();

    const handleSubmit = async (e) => {
        e.preventDefault();

        if (password !== passwordConfirmation) {
            alert("Password dan konfirmasi password tidak cocok");
            return;
        }

        try {
            // 1️⃣ REGISTER
            const res = await API.post("/register", { name, email, password, password_confirmation: passwordConfirmation });

            console.log("REGISTER RESPONSE:", res.data);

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
            console.error("REGISTER ERROR:", err);
            alert("Registrasi gagal! " + (err.response?.data?.message || "Coba lagi"));
        }
    };

    return (
        <div className="min-h-screen flex items-center justify-center bg-gray-100">
            <form
                onSubmit={handleSubmit}
                className="bg-white p-8 rounded-xl shadow-lg w-full max-w-md"
            >
                <h2 className="text-3xl font-bold mb-6 text-center text-indigo-600">
                    Register
                </h2>

                <input
                    type="text"
                    placeholder="Nama"
                    className="w-full mb-4 p-3 border rounded"
                    value={name}
                    onChange={(e) => setName(e.target.value)}
                    required
                />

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
                    className="w-full mb-4 p-3 border rounded"
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    required
                />

                <input
                    type="password"
                    placeholder="Konfirmasi Password"
                    className="w-full mb-6 p-3 border rounded"
                    value={passwordConfirmation}
                    onChange={(e) => setPasswordConfirmation(e.target.value)}
                    required
                />

                <button
                    type="submit"
                    className="w-full bg-indigo-600 text-white py-3 rounded font-semibold hover:bg-indigo-700"
                >
                    Register
                </button>

                <p className="text-center mt-4">
                    Sudah punya akun?{" "}
                    <Link to="/login" className="text-indigo-600 hover:underline">
                        Login di sini
                    </Link>
                </p>
            </form>
        </div>
    );
}