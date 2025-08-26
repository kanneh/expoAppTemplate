import { useState, useEffect } from 'react';

export function useDebounce(value:String, delay:number): String {
  // State to store the debounced value
  const [debouncedValue, setDebouncedValue] = useState(value);

  useEffect(() => {
    // Set a timer to update the debounced value after the delay
    const handler = setTimeout(() => {
      setDebouncedValue(value);
    }, delay);

    // This is the cleanup function. It runs whenever the component unmounts
    // or when the 'value' or 'delay' dependencies change.
    // It clears the previous timer, preventing it from firing.
    return () => {
      clearTimeout(handler);
    };
  }, [value, delay]); // The effect is re-run if 'value' or 'delay' changes.

  return debouncedValue;
}