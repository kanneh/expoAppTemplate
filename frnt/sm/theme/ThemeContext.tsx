import React, {createContext, use, useContext} from "react";
import { useColorScheme } from "@/hooks/useColorScheme";
import { lightTheme, darkTheme } from "./theme";

const ThemeContext = createContext(lightTheme);

export const useTheme = () => useContext(ThemeContext);
export const ThemeProvider = ({ children }: { children: React.ReactNode }) => {
  const colorScheme = useColorScheme();
  const theme = colorScheme === 'dark' ? darkTheme : lightTheme;

  return (
    <ThemeContext.Provider value={theme}>
      {children}
    </ThemeContext.Provider>
  );
};