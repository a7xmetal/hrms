import React, {
    createContext,
    useState,
    useEffect,
    type ReactNode,
} from "react";
import axios, { type AxiosResponse } from "axios";

// Define types for the user and the context value
interface User {
    id: number;
    email: string;
    // Add other user properties if needed
}

interface AuthContextType {
    user: User | null;
    login: (email: string, password: string) => Promise<void>;
    logout: () => void;
}

const AuthContext = createContext<AuthContextType | undefined>(undefined);

interface AuthProviderProps {
    children: ReactNode;
}

const AuthProvider: React.FC<AuthProviderProps> = ({ children }) => {
    const [user, setUser] = useState<User | null>(null);

    useEffect(() => {
        axios
            .get<User>("/api/user")
            .then((response: AxiosResponse<User>) => {
                setUser(response.data);
            })
            .catch(() => {
                setUser(null);
            });
    }, []);

    const login = async (email: string, password: string) => {
        try {
            const response = await axios.post<{
                access_token: string;
                user: User;
            }>("/api/login", { email, password });

            axios.defaults.headers.common[
                "Authorization"
            ] = `Bearer ${response.data.access_token}`;
            setUser(response.data.user);
        } catch (error) {
            console.error(error);
        }
    };

    const logout = () => {
        axios.post("/api/logout").then(() => {
            setUser(null);
            delete axios.defaults.headers.common["Authorization"];
        });
    };

    return (
        <AuthContext.Provider value={{ user, login, logout }}>
            {children}
        </AuthContext.Provider>
    );
};

export { AuthProvider, AuthContext };
