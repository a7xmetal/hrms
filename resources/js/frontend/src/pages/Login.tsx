import axios from "axios";
import React, { useState } from "react";

import { ToastContainer, toast } from "react-toastify";

const RegistrationForm = () => {
    const [isLoading, setIsLoading] = useState(false); // Add loading state

    const [email, setEmail] = useState("");
    const [password, setPassword] = useState("");
    const handleSubmit: React.FormEventHandler = (e) => {
        e.preventDefault(); // Prevents the default form submission behavior (page reload)

        // Frontend validation
        if (!email || !password) {
            toast.error("All fields are required!");
            return;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            toast.error("Please enter a valid email!");
            return;
        }

        if (password.length < 6) {
            toast.error("Password must be at least 6 characters!");
            return;
        }

        // Set loading state to true
        setIsLoading(true);

        // If validation passes, send request
        axios
            .post("/api/v1/login", {
                email,
                password,
            })
            .then(function (response) {
                console.log(response);
                toast.success("Login successful!"); // Show success toast only if registration is successful
            })
            .catch(function (error) {
                setIsLoading(false); // Set loading state to false if request fails
                //  Field-specific errors
                const errors = error.response?.data?.errors;
                if (errors) {
                    Object.keys(errors).forEach((error) => {
                        errors[error].forEach((message: string) => {
                            toast.error(message); // show each field error
                        });
                    });
                }

                // General message fallback
                else if (error.response?.data?.message) {
                    toast.error(error.response.data.message);
                }
            })
            .finally(() => {
                // Set loading state to false after request completes
                setIsLoading(false);
            });
    };
    return (
        <div className="max-w-sm mx-auto p-6 bg-white rounded-lg shadow-md">
            <h2 className="text-2xl font-bold text-center mb-6">
                Login Account
            </h2>
            <ToastContainer />
            <form onSubmit={handleSubmit}>
                <div className="mb-4">
                    <label
                        htmlFor="email"
                        className="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        className="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter your email"
                        value={email}
                        onChange={(e) => setEmail(e.target.value)}
                    />
                </div>

                <div className="mb-4">
                    <label
                        htmlFor="password"
                        className="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Password
                    </label>
                    <input
                        type="password"
                        id="password"
                        className="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter your password"
                        value={password}
                        onChange={(e) => setPassword(e.target.value)}
                    />
                </div>

                <button
                    type="submit"
                    className="w-full py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition duration-200"
                    disabled={isLoading} // Disable button when loading
                >
                    {isLoading ? "Registering..." : "Register"}{" "}
                    {/* Display loading text */}
                </button>
            </form>
        </div>
    );
};

export default RegistrationForm;
