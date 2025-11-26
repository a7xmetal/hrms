import React, { useState, useContext } from "react";
import { AuthContext } from "./AuthContext";

const LoginComponent: React.FC = () => {
    // Use context with appropriate typing
    const { login } = useContext(AuthContext)!; // Using `!` because we know the context will be available

    const [email, setEmail] = useState<string>(""); // Type state as a string
    const [password, setPassword] = useState<string>(""); // Type state as a string

    // Handle login with types for email and password
    const handleLogin = () => {
        login(email, password);
    };

    return (
        <div>
            <input
                type="email"
                value={email}
                onChange={(e: React.ChangeEvent<HTMLInputElement>) =>
                    setEmail(e.target.value)
                }
                placeholder="Email"
            />
            <input
                type="password"
                value={password}
                onChange={(e: React.ChangeEvent<HTMLInputElement>) =>
                    setPassword(e.target.value)
                }
                placeholder="Password"
            />
            <button onClick={handleLogin}>Login</button>
        </div>
    );
};

export default LoginComponent;
